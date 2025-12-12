@extends('layout.app')

@section('title', $product->name)

@section('content')
<div class="container py-5">
    
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
            <li class="breadcrumb-item active">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Product Image -->
        <div class="col-lg-5 mb-4">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" 
                     alt="{{ $product->name }}" 
                     class="img-fluid rounded shadow-lg"
                     style="width: 100%; height: auto;">
            @else
                <div class="bg-light rounded shadow d-flex align-items-center justify-content-center" 
                     style="height: 400px;">
                    <div class="text-center">
                        <i class="bi bi-image" style="font-size: 4rem; color: #ccc;"></i>
                        <p class="text-muted mt-3">No image available</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Product Details -->
        <div class="col-lg-7">
            <div class="mb-3">
                @if($product->is_featured)
                    <span class="badge bg-warning text-dark mb-2">
                        <i class="bi bi-star-fill"></i> Featured
                    </span>
                @endif
                <span class="badge bg-secondary">{{ $product->category }}</span>
            </div>

            <h1 class="fw-bold display-5 mb-3">{{ $product->name }}</h1>

            <h2 class="text-primary fw-bold mb-4">
                ${{ number_format($product->price, 2) }}
            </h2>

            <!-- Stock Status -->
            <div class="mb-4">
                <h5 class="fw-bold">Availability:</h5>
                @if($product->stock > 10)
                    <span class="badge bg-success fs-6">
                        <i class="bi bi-check-circle"></i> In Stock ({{ $product->stock }} available)
                    </span>
                @elseif($product->stock > 0)
                    <span class="badge bg-warning text-dark fs-6">
                        <i class="bi bi-exclamation-triangle"></i> Low Stock ({{ $product->stock }} left)
                    </span>
                @else
                    <span class="badge bg-danger fs-6">
                        <i class="bi bi-x-circle"></i> Out of Stock
                    </span>
                @endif
            </div>

            <!-- Description -->
            <div class="mb-4">
                <h5 class="fw-bold mb-3">Description</h5>
                <p class="text-muted" style="line-height: 1.8; font-size: 1.1rem;">
                    {{ $product->description }}
                </p>
            </div>

            <!-- Product Info Card -->
            <div class="card bg-light mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Product Information</h6>
                    <div class="row g-3">
                        <div class="col-6">
                            <small class="text-muted d-block">Product ID</small>
                            <strong>#{{ $product->id }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Category</small>
                            <strong>{{ $product->category }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Created</small>
                            <strong>{{ $product->created_at->format('M d, Y') }}</strong>
                        </div>
                        <div class="col-6">
                            <small class="text-muted d-block">Last Updated</small>
                            <strong>{{ $product->updated_at->format('M d, Y') }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <!-- Action Buttons -->
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-lg">
                    <i class="bi bi-pencil-square"></i> Edit Product
                </a>
                <a href="{{ route('products.index') }}" class="btn btn-secondary btn-lg">
                    <i class="bi bi-arrow-left"></i> Back to List
                </a>
                <button type="button" 
                        class="btn btn-danger btn-lg" 
                        data-bs-toggle="modal" 
                        data-bs-target="#deleteModal">
                    <i class="bi bi-trash"></i> Delete
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle-fill"></i> Confirm Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="bi bi-trash" style="font-size: 3rem; color: #dc3545;"></i>
                <h5 class="mt-3">Delete "{{ $product->name }}"?</h5>
                <p class="text-muted">This action cannot be undone. All product data will be permanently deleted.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>
                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash"></i> Yes, Delete Product
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection