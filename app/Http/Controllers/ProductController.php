<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::orderBy('created_at', 'desc')->get();
        return view('admin.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.products.create'); // Fixed: was 'admin.product.create'
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'stock' => 'required|integer|min:0',
            'is_featured' => 'nullable|boolean' // Added 'nullable'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        // Handle is_featured checkbox (unchecked checkboxes don't send data)
        $validated['is_featured'] = $request->has('is_featured') ? 1 : 0;

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('admin.products.show', compact('product')); 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product) // Fixed: changed 'string $id' to 'Product $product'
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|string',
            'image' => 'nullable|image|max:2048',
            'stock' => 'required|integer|min:0',
            'is_featured' => 'nullable|boolean'
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && \Storage::disk('public')->exists($product->image)) {
                \Storage::disk('public')->delete($product->image);
            }
            
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        // Handle is_featured checkbox
        $validated['is_featured'] = $request->has('is_featured') ? 1 : 0;

        $product->update($validated);

        return redirect()->route('products.index') // Fixed: was 'product.index'
            ->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product) // Fixed: changed 'string $id' to 'Product $product'
    {
        // Delete image if exists
        if ($product->image && \Storage::disk('public')->exists($product->image)) {
            \Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index') // Fixed: was 'product.index'
            ->with('success', 'Product deleted successfully!'); 
    }

    /**
     * Search products (handles legacy /products/search hits to avoid 500s).
     */
    public function search(Request $request)
    {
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
                \Log::warning('debug_log_write_failed', ['payload' => $payload, 'path' => $logPath]);
            }
        };
        $writeLog([
            'hypothesisId' => 'F',
            'location' => 'ProductController@search:entry',
            'message' => 'Legacy product search hit ProductController',
            'data' => ['params' => $request->all()],
        ]);
        // #endregion

        $query = $request->get('q');
        $category = $request->get('category');

        $products = Product::query();

        if ($query) {
            $products->where('name', 'LIKE', "%{$query}%");
            $writeLog([
                'hypothesisId' => 'F',
                'location' => 'ProductController@search:queryFilter',
                'message' => 'Applied name filter',
                'data' => ['q' => $query],
            ]);
        }

        if ($category && $category !== 'all') {
            $products->where('category', $category);
            $writeLog([
                'hypothesisId' => 'F',
                'location' => 'ProductController@search:categoryFilter',
                'message' => 'Applied category filter',
                'data' => ['category' => $category],
            ]);
        }

        $results = $products->limit(10)->get();

        $writeLog([
            'hypothesisId' => 'F',
            'location' => 'ProductController@search:results',
            'message' => 'Legacy search produced results',
            'data' => [
                'returned' => $results->count(),
                'firstIds' => $results->pluck('id')->take(5),
                'firstNames' => $results->pluck('name')->take(5),
            ],
        ]);

        // If AJAX/JSON request, return JSON similar to SearchController
        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'count' => $results->count(),
                'products' => $results
            ]);
        }

        // Otherwise render the existing layout search results view
        return view('layout.search-results', [
            'products' => $results,
            'query' => $query,
        ]);
    }
        
}