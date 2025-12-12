@extends('layout.app')

@section('title', 'Product Detail - Game Dock')

@section('content')
<section class="product-detail py-5">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- Product Image -->
            <div class="col-md-6 text-center">
                <div class="product-image shadow-sm rounded-4 p-3 bg-dark-subtle">
                    <img src="{{ asset('images/PS5.jpg') }}" class="img-fluid rounded-4" alt="Playstation 5 Console ">
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-md-6">
                <h1 class="fw-bold mb-3 text-primary">Playstation 5 Console</h1>
                <h5 class="text-muted mb-4">Next-Gen Power for True Gamers</h5>

                <p class="text-light-emphasis mb-4">
                    Experience lightning-fast loading with an ultra-high-speed SSD, deeper immersion with support for
                    haptic feedback, adaptive triggers, and 3D Audio, and an all-new generation of incredible PlayStation® games.
                </p>

                <h3 class="text-success fw-bold mb-4">$625</h3>

                <div class="mb-4 d-flex align-items-center gap-3">
                    <label for="quantity" class="fw-semibold">Quantity:</label>
                    <input type="number" id="quantity" class="form-control w-25" value="1" min="1">
                </div>

                <div class="d-flex gap-3">
                    <a href="{{ url('/checkout') }}" class="btn btn-primary px-4 py-2">Buy Now</a>
                    <a href="{{ url('/cart') }}" class="btn btn-outline-light px-4 py-2">Add to Cart</a>
                </div>

                <hr class="my-5 text-secondary">

                <div>
                    <h5 class="fw-semibold mb-2">Product Highlights:</h5>
                    <ul class="list-unstyled text-light-emphasis">
                        <li>Ultra-fast SSD for instant load times</li>
                        <li>DualSense controller with adaptive triggers</li>
                        <li>3D Audio for immersive sound</li>
                        <li>4K gaming at up to 120 FPS</li>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
