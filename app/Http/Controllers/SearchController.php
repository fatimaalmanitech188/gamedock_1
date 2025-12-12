<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    // For web routes
    public function search(Request $request)
    {
        $query = $request->get('q');
        $category = $request->get('category');

        // #region agent log
        $logPath = base_path('.cursor/debug.log');
        if (!is_dir(dirname($logPath))) {
            @mkdir(dirname($logPath), 0777, true);
        }
        $writeLog = function (array $payload) use ($logPath) {
            $payload = array_merge([
                'sessionId' => 'debug-session',
                'runId' => 'run1',
                'timestamp' => (int) round(microtime(true) * 1000),
            ], $payload);
            $result = @file_put_contents($logPath, json_encode($payload) . PHP_EOL, FILE_APPEND);
            if ($result === false) {
                // Fallback so we know logging failed
                \Log::warning('debug_log_write_failed', ['payload' => $payload, 'path' => $logPath]);
            }
        };
        $writeLog([
            'hypothesisId' => 'A',
            'location' => 'SearchController@search:entry',
            'message' => 'Search request received',
            'data' => ['q' => $query, 'category' => $category, 'params' => $request->all()],
        ]);
        // #endregion

        $products = Product::query();

        if ($query) {
            $products->where('name', 'LIKE', "%{$query}%");

            // #region agent log
            $writeLog([
                'hypothesisId' => 'A',
                'location' => 'SearchController@search:queryFilter',
                'message' => 'Applied name filter',
                'data' => ['q' => $query],
            ]);
            // #endregion
        }

        if ($category && $category !== 'all') {
            $products->where('category', $category);

            // #region agent log
            $writeLog([
                'hypothesisId' => 'B',
                'location' => 'SearchController@search:categoryFilter',
                'message' => 'Applied category filter',
                'data' => ['category' => $category],
            ]);
            // #endregion
        }

        $results = $products->limit(10)->get();

        // #region agent log
        $writeLog([
            'hypothesisId' => 'C',
            'location' => 'SearchController@search:results',
            'message' => 'Query executed',
            'data' => [
                'returned' => $results->count(),
                'firstIds' => $results->pluck('id')->take(5),
                'firstNames' => $results->pluck('name')->take(5),
                'totalProducts' => Product::count(),
                'categoryCounts' => Product::selectRaw('category, COUNT(*) as c')->groupBy('category')->orderByDesc('c')->limit(5)->pluck('c', 'category'),
            ],
        ]);
        // #endregion

        return response()->json([
            'success' => true,
            'count' => $results->count(),
            'products' => $results
        ]);
    }

    // For API routes (optional - returns more structured data)
    public function apiSearch(Request $request)
    {
        $query = $request->get('q');
        $category = $request->get('category');

        $products = Product::query();

        if ($query) {
            $products->where('name', 'LIKE', "%{$query}%");
        }

        if ($category && $category !== 'all') {
            $products->where('category', $category);
        }

        $results = $products->limit(10)->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Search completed successfully',
            'data' => [
                'total' => $results->count(),
                'products' => $results->map(function($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'category' => $product->category,
                        'price' => $product->price,
                        'image' => $product->image ? asset('storage/' . $product->image) : null,
                        'stock' => $product->stock,
                        'is_featured' => $product->is_featured,
                    ];
                })
            ]
        ], 200);
    }
}