<header class="header">
    <a href="{{ url('/') }}" class="logo">Game<span>Dock</span></a>

    <nav>
        <ul class="nav-menu">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ route('products.page') }}">Products</a></li>
            <li><a href="{{ url('/new-releases') }}">New Releases</a></li>
            <li><a href="{{ url('/contact') }}">Contact</a></li>
        </ul>
    </nav>

    <div class="nav-actions">
        <a href="{{ route('admin.home') }}">
            <button style="padding:10px 20px; font-size:16px;">Manage Products</button>
        </a>
        
        <a href="{{ url('/cart') }}" class="cart-btn">🛒 Cart (0)</a>
    </div>

    
    <!-- Search Bar Below Header -->
    <div class="container mt-3 d-flex justify-content-center">
        @include('components.search-bar')
    </div>

</header>