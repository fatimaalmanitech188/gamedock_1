@extends('layout.app')

@section('title', 'New Releases - Game Dock')

@section('content')
<section class="new-releases-section py-5">
    <div class="container">
        <h2 class="text-center text-primary fw-bold mb-5">Latest Game Releases</h2>

        <div class="row g-4">
            <!-- 🎮 Playstation Cards -->
            <div class="col-12">
                <h4 class="text-light mb-3 border-bottom pb-2">PlayStation Cards</h4>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-dark text-white border-0 shadow-sm h-100 text-center">
                    <img src="{{ asset('images/$20_PS_Card.jpg') }}" class="card-img-top" alt="$10 Playstation Card">
                    <div class="card-body">
                        <h5 class="card-title">$10 Playstation Card</h5>
                        <p class="fw-bold text-primary">$10</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-dark text-white border-0 shadow-sm h-100 text-center">
                    <img src="{{ asset('images/$20_PS_Card.jpg') }}" class="card-img-top" alt="$20 Playstation Card">
                    <div class="card-body">
                        <h5 class="card-title">$20 Playstation Card</h5>
                        <p class="fw-bold text-primary">$20</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>

            <!-- 🎮 Xbox Cards -->
            <div class="col-12 mt-5">
                <h4 class="text-light mb-3 border-bottom pb-2">Xbox Cards</h4>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-dark text-white border-0 shadow-sm h-100 text-center">
                    <img src="{{ asset('images/$50_Xbox_Card.jpg') }}" class="card-img-top" alt="$50 Xbox Card">
                    <div class="card-body">
                        <h5 class="card-title">$50 Xbox Card</h5>
                        <p class="fw-bold text-primary">$50</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-dark text-white border-0 shadow-sm h-100 text-center">
                    <img src="{{ asset('images/$100_xbox_card.png') }}" class="card-img-top" alt="$100 Xbox Card">
                    <div class="card-body">
                        <h5 class="card-title">$100 Xbox Card</h5>
                        <p class="fw-bold text-primary">$100</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>

            <!-- 🕹️ Consoles -->
            <div class="col-12 mt-5">
                <h4 class="text-light mb-3 border-bottom pb-2">Consoles</h4>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-dark text-white border-0 shadow-sm h-100 text-center">
                    <img src="{{ asset('images/PS5.jpg') }}" class="card-img-top" alt="PlayStation 5">
                    <div class="card-body">
                        <h5 class="card-title">PlayStation 5</h5>
                        <p class="fw-bold text-primary">$625</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-dark text-white border-0 shadow-sm h-100 text-center">
                    <img src="{{ asset('images/XBOX.jpg') }}" class="card-img-top" alt="Xbox Series X">
                    <div class="card-body">
                        <h5 class="card-title">Xbox Series X</h5>
                        <p class="fw-bold text-primary">$600</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>

            <!-- 🎧 Headphones -->
            <div class="col-12 mt-5">
                <h4 class="text-light mb-3 border-bottom pb-2">Headphones</h4>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-dark text-white border-0 shadow-sm h-100 text-center">
                    <img src="{{ asset('images/PS_Headphoen.jpg') }}" class="card-img-top" alt="Playstation Headphones">
                    <div class="card-body">
                        <h5 class="card-title">Playstation Headphones</h5>
                        <p class="fw-bold text-primary">$100</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-md-4 col-lg-3">
                <div class="card bg-dark text-white border-0 shadow-sm h-100 text-center">
                    <img src="{{ asset('images/Xbox_headphones.jpg') }}" class="card-img-top" alt="Xbox Headphones">
                    <div class="card-body">
                        <h5 class="card-title">Xbox Headphones</h5>
                        <p class="fw-bold text-primary">$95</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">View Details</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
