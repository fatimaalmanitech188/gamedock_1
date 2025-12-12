@extends('layout.app')

@section('title', 'Cards & Consoles - Game Dock')

@section('content')
<section class="products-section py-5">
    <div class="container">
        <h2 class="text-center mb-5 text-uppercase fw-bold text-primary">Cards, Consoles & Accessories</h2>

        <div class="row g-4">

            <!-- Playstation Cards -->
            <div class="col-12">
                <h4 class="mb-3 border-bottom pb-2">Playstation Cards</h4>
            </div>

            

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/$20_PS_Card.jpg') }}" class="card-img-top" alt="$20 Playstation Card">
                    <div class="card-body">
                        <h5 class="card-title">$20 Playstation Card</h5>
                        <p class="card-text">$20</p>
                        <a href="{{ url('/cart') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/$50_PS_Card.jpg') }}" class="card-img-top" alt="$50 Playstation Card">
                    <div class="card-body">
                        <h5 class="card-title">$50 Playstation Card</h5>
                        <p class="card-text">$50</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/$100_PS_Card.jpg') }}" class="card-img-top" alt="$100 Playstation Card">
                    <div class="card-body">
                        <h5 class="card-title">$100 Playstation Card</h5>
                        <p class="card-text">$100</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>


         <!-- Playstation Games -->
            <div class="col-12 mt-5">
                <h4 class="mb-3 border-bottom pb-2">Playstation Games</h4>
            </div>


            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/FIFA_PS.jpg') }}" class="card-img-top" alt="FIFA 2k26">
                    <div class="card-body">
                        <h5  class="card-title text-black">Fifa 26</h5>
                        <p class="card-text">$39</p>
                        <a href="{{ url('/cart') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/Fortnite_PS.jpg') }}" class="card-img-top" alt="Fortnite">
                    <div class="card-body">
                        <h5 class="card-title">Fortnite</h5>
                        <p class="card-text">$20</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/MC_PS.jpg') }}" class="card-img-top" alt="Minecraft">
                    <div class="card-body">
                        <h5 class="card-title">Minecraft</h5>
                        <p class="card-text">$19</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/C2_PS.jpg') }}" class="card-img-top" alt="Ashes Cricket Game">
                    <div class="card-body">
                        <h5 class="card-title">Ashes Cricket Game</h5>
                        <p class="card-text">$39</p>
                        <a href="{{ url('/cart') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/HZD_PS.jpg') }}" class="card-img-top" alt="Horizon Zero Dawn">
                    <div class="card-body">
                        <h5 class="card-title">Horizon Zero Dawn</h5>
                        <p class="card-text">$20</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/NBA_2k26_PS.jpg') }}" class="card-img-top" alt="NBA">
                    <div class="card-body">
                        <h5 class="card-title">NBA 2k26</h5>
                        <p class="card-text">$39</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            
            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/RDR II_PS.jpg') }}" class="card-img-top" alt="Red Dead Redemption">
                    <div class="card-body">
                        <h5 class="card-title">Red Dead Redemption</h5>
                        <p class="card-text">$30</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/TDSC_PS.jpg') }}" class="card-img-top" alt="Test Drive Solar Crown">
                    <div class="card-body">
                        <h5 class="card-title">Test Drive Solar Crown</h5>
                        <p class="card-text">$18</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>
            

            <!-- Xbox Cards -->
            <div class="col-12 mt-5">
                <h4 class="mb-3 border-bottom pb-2">Xbox Cards</h4>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/$50_Xbox_Card.jpg') }}" class="card-img-top" alt="$50 Xbox Card">
                    <div class="card-body">
                        <h5 class="card-title">$50 Xbox Card</h5>
                        <p class="card-text">$50</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/$100_xbox_card.png') }}" class="card-img-top" alt="$100 Xbox Card">
                    <div class="card-body">
                        <h5 class="card-title">$100 Xbox Card</h5>
                        <p class="card-text">$100</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>


            <!-- Xbox Game -->
            <div class="col-12 mt-5">
                <h4 class="mb-3 border-bottom pb-2">Xbox Games</h4>
            </div>


        
            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/Fortnite_XBOX.jpg') }}" class="card-img-top" alt="Fornite XBOX">
                    <div class="card-body">
                        <h5 class="card-title">Fortnite</h5>
                        <p class="card-text">$50</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/C2_Xbox.jpg') }}" class="card-img-top" alt="Cricket Game">
                    <div class="card-body">
                        <h5 class="card-title">Cricket Game</h5>
                        <p class="card-text">$100</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>


            
            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/TDSC_XBOX.jpg') }}" class="card-img-top" alt="Test Drive Unlimited 3">
                    <div class="card-body">
                        <h5 class="card-title">Test Drive Solar Crown</h5>
                        <p class="card-text">$50</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/C1_Xbox.jpg') }}" class="card-img-top" alt="Cricket Game">
                    <div class="card-body">
                        <h5 class="card-title">Cricket Game</h5>
                        <p class="card-text">$30</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>


             <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/RDR II_Xbox.jpg') }}" class="card-img-top" alt="Red Dead Redemption">
                    <div class="card-body">
                        <h5 class="card-title">Red Dead Redemption</h5>
                        <p class="card-text">$30</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/NBA_2K26_XBOX.jpg') }}" class="card-img-top" alt="NBA 2k26">
                    <div class="card-body">
                        <h5 class="card-title">NBA 2K26</h5>
                        <p class="card-text">$30</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>


            
            <!-- Nintendo Game  -->
            <div class="col-12 mt-5">
                <h4 class="mb-3 border-bottom pb-2">Nintendo Games </h4>
            </div>

            
            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/Resort_Wii.jpg') }}" class="card-img-top" alt="Wii Resort ">
                    <div class="card-body">
                        <h5 class="card-title">Wii Resort</h5>
                        <p class="card-text">$35</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/Sports_Wii.jpg') }}" class="card-img-top" alt="Wii Sports">
                    <div class="card-body">
                        <h5 class="card-title">Wii Sports</h5>
                        <p class="card-text">$36</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            
            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/Fifa_S.jpg') }}" class="card-img-top" alt="Fifa 2k26">
                    <div class="card-body">
                        <h5 class="card-title">Fifa 2026</h5>
                        <p class="card-text">$31</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/Mario_K_S.jpg') }}" class="card-img-top" alt="Mario Kart">
                    <div class="card-body">
                        <h5 class="card-title">Mario Kart</h5>
                        <p class="card-text">$80</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            
            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/PS5.jpg') }}" class="card-img-top" alt="Playstation 5">
                    <div class="card-body">
                        <h5 class="card-title">Playstation 5</h5>
                        <p class="card-text">$625</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/Deca_Sports_Wii.jpg') }}" class="card-img-top" alt="Deca Sports ">
                    <div class="card-body">
                        <h5 class="card-title">Deca Sports 2</h5>
                        <p class="card-text">$34</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            
            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/Nintendo_Sports.jpg') }}" class="card-img-top" alt="Nintendo Sports">
                    <div class="card-body">
                        <h5 class="card-title">Nintendo Sports Switch </h5>
                        <p class="card-text">$625</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            


            <!-- Consoles -->
            <div class="col-12 mt-5">
                <h4 class="mb-3 border-bottom pb-2">Consoles</h4>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/PS5.jpg') }}" class="card-img-top" alt="Playstation 5">
                    <div class="card-body">
                        <h5 class="card-title">Playstation 5</h5>
                        <p class="card-text">$625</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/XBOX.jpg') }}" class="card-img-top" alt="Xbox Series X">
                    <div class="card-body">
                        <h5 class="card-title">Xbox Series X</h5>
                        <p class="card-text">$600</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <!-- Headphones -->
            <div class="col-12 mt-5">
                <h4 class="mb-3 border-bottom pb-2">Headphones</h4>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/PS_Headphoen.jpg') }}" class="card-img-top" alt="Playstation Headphones">
                    <div class="card-body">
                        <h5 class="card-title">Playstation Headphones</h5>
                        <p class="card-text">$100</p>
                        <a href="{{ url('/product-detail') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card text-center">
                    <img src="{{ asset('images/Xbox_headphones.jpg') }}" class="card-img-top" alt="Xbox Headphones">
                    <div class="card-body">
                        <h5 class="card-title">Xbox Headphones</h5>
                        <p class="card-text">$95</p>
                        <a href="{{ url('/cart') }}" class="btn btn-outline-primary">Buy Now</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
