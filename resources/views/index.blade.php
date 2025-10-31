@extends('layout.app')

@section('title', 'Welcome to Game Dock')

@section('content')

<!-- Hero Section -->
<section class="hero text-center py-5">
    <h1 class="fw-bold text-primary">Welcome to Game Dock</h1>
    <p class="text-muted mb-4">Your one-stop destination for gaming CDs, digital keys, and collector editions.</p>
    <a href="{{ url('/new-releases') }}" class="btn btn-primary btn-lg">Shop Now</a>
</section>

<!-- Categories Section -->
<section class="categories py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Explore Our Categories</h2>
        <div class="row text-center g-4">
            
            <div class="col-md-3">
                <div class="category-card p-3 bg-white shadow-sm rounded">
                    <img src="{{ asset('images/Xbox_logo.png') }}" class="img-fluid mb-3" alt="Xbox Games">
                    <h4>Xbox Games</h4>
                    <a href="{{ url('/product') }}" class="btn btn-outline-primary mt-2">Shop Xbox</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="category-card p-3 bg-white shadow-sm rounded">
                    <img src="{{ asset('images/PS_LOGO.png') }}" class="img-fluid mb-3" alt="PlayStation Games">
                    <h4>PlayStation Games</h4>
                    <a href="{{ url('/products') }}" class="btn btn-outline-primary mt-2">Shop PlayStation</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="category-card p-3 bg-white shadow-sm rounded">
                    <img src="{{ asset('images/N_Logo.png') }}" class="img-fluid mb-3" alt="Nintendo Games">
                    <h4>Nintendo Games</h4>
                    <a href="{{ url('/products') }}" class="btn btn-outline-primary mt-2">Shop Nintendo</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="category-card p-3 bg-white shadow-sm rounded">
                    <img src="{{ asset('images/Card_logo.png') }}" class="img-fluid mb-3" alt="Game Cards">
                    <h4>Game Cards</h4>
                    <a href="{{ url('/products') }}" class="btn btn-outline-primary mt-2">Buy Cards</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Featured Games -->
<section class="featured py-5">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Top Selling Games</h2>
        <div class="row g-4 text-center">

            <div class="col-md-3">
                <div class="game-card p-3 bg-white shadow-sm rounded">
                    <img src="{{ asset('images/FIFA_PS.jpg') }}" class="img-fluid mb-3" alt="FIFA 26">
                    <h4>FIFA 26</h4>
                    <p class="text-muted">$39</p>
                    <a href="{{ url('/product-detail') }}" class="btn btn-primary">Buy Now</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="game-card p-3 bg-white shadow-sm rounded">
                    <img src="{{ asset('images/Mario_K_S.jpg') }}" class="img-fluid mb-3" alt="Mario Kart">
                    <h4>Mario Kart</h4>
                    <p class="text-muted">$29</p>
                    <a href="{{ url('/product-detail') }}" class="btn btn-primary">Buy Now</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="game-card p-3 bg-white shadow-sm rounded">
                    <img src="{{ asset('images/NBA_2K26_XBOX.jpg') }}" class="img-fluid mb-3" alt="NBA 2K26">
                    <h4>NBA 2K26</h4>
                    <p class="text-muted">$49</p>
                    <a href="{{ url('/product-detail') }}" class="btn btn-primary">Buy Now</a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="game-card p-3 bg-white shadow-sm rounded">
                    <img src="{{ asset('images/MC_PS.jpg') }}" class="img-fluid mb-3" alt="Minecraft">
                    <h4>Minecraft</h4>
                    <p class="text-muted">$19</p>
                    <a href="{{ url('/product-detail') }}" class="btn btn-primary">Buy Now</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Why Choose Game Dock?</h2>
        <div class="row g-4 text-center">

            <div class="col-md-3">
                <div class="p-4 bg-white shadow-sm rounded">
                    <h5>Instant Access</h5>
                    <p>Purchase and start playing immediately with digital delivery.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-white shadow-sm rounded">
                    <h5>Secure Payments</h5>
                    <p>All transactions are encrypted and protected.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-white shadow-sm rounded">
                    <h5>Global Shipping</h5>
                    <p>We deliver physical copies and accessories worldwide.</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="p-4 bg-white shadow-sm rounded">
                    <h5>Loyalty Rewards</h5>
                    <p>Earn points and get exclusive discounts on your next purchase.</p>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
