@extends('layout.app')

@section('content')
<div class="container my-5">
    <h2>Search Results for "{{ $query }}"</h2>
    <p class="text-muted">Found {{ $products->count() }} product(s)</p>

    @if($products->isEmpty())
        <div class="alert alert-info">
            <p class="mb-0">No products found matching your search.</p>
        </div>
    @else
        <div class="row">
            @foreach($products as $product)
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        @if($product->image)
                            <img src="{{ asset($product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted">{{ $product->category }}</p>
                            <p class="card-text fw-bold">${{ number_format($product->price, 2) }}</p>
                            <a href="{{ route('product.show', $product->id) }}" class="btn btn-primary">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <a href="{{ url('/') }}" class="btn btn-secondary mt-3">Back to Home</a>
</div>
@endsection