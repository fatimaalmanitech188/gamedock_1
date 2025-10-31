<header class="header">
    <a href="{{ url('/') }}" class="logo">Game<span>Dock</span></a>

    <nav>
        <ul class="nav-menu">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/products') }}">Products</a></li>
            <li><a href="{{ url('/new-releases') }}">New Releases</a></li>
            <li><a href="{{ url('/contact') }}">Contact</a></li>
        </ul>
    </nav>

    <div class="nav-actions">
        <a href="{{ url('/cart') }}" class="cart-btn">🛒 Cart (0)</a>
    </div>
</header>