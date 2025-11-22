<header id="site-header" role="banner" class="site-header">
    <div class="site-branding">
        <h1 class="site-logo-text">{{ config('app.name', 'Lightique') }}</h1>
    </div>

    <div class="header-right">

        {{-- NAVIGATION --}}
        <nav class="main-navigation" aria-label="Main">
            <ul class="menu">
                <li>
                    <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>Home</a>
                </li>
                <li>
                    <a href="{{ route('shop.index') }}" @class(['active' => request()->routeIs('shop.*')])>Categories</a>
                </li>
                <li>
                    <a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>Our Story</a>
                </li>
                @guest
                    <li>
                        <a href="{{ route('account.login') }}" @class(['active' => request()->routeIs('account.*')]) class="icon-link"
                            aria-label="Login" title="Login add to cart">
                            <i class="fa-solid fa-user"></i>
                        </a>
                    </li>
                @else
                    <li>
                        <a href="{{ route('account.profile') }}" @class(['active' => request()->routeIs('account.*')]) class="icon-link"
                            aria-label="Profile" title="Profile">
                            <i class="fa-solid fa-user"></i>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('cart.index') }}" @class(['active' => request()->routeIs('cart.*')]) class="icon-link" aria-label="Cart"
                            title="Cart">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </a>
                    </li>
                @endguest
            </ul>
        </nav>
    </div>
</header>
