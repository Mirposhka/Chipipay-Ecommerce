@php
    $settings = Helper::settings();
    $headerCategories = Helper::getAllCategory();
    $wishlistItems = Helper::getAllProductFromWishlist();
    $cartItems = Helper::getAllProductFromCart();
    $cartSubtotal = (float) $cartItems->sum('amount');
    $freeShippingGoal = 1500.0;
    $freeShippingRemaining = max(0.0, $freeShippingGoal - $cartSubtotal);
    $freeShippingPct = min(100, (int) round(($cartSubtotal / $freeShippingGoal) * 100));
    $brandInitial = strtoupper(substr(config('app.name', 'C'), 0, 1));
@endphp
<header class="header shop">
    <div class="topbar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="topbar-announcement">
                        <strong>Free standard shipping</strong> on orders over ₱1,500 &middot; 30-day returns
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="right-content text-lg-right">
                        <ul class="list-main justify-content-lg-end">
                            @if(optional($settings)->phone)
                                <li><i class="ti-headphone-alt"></i> <a href="tel:{{ $settings->phone }}">{{ $settings->phone }}</a></li>
                            @endif
                            <li><i class="fa fa-truck"></i> <a href="{{ route('order.track') }}">Track Order</a></li>
                            @auth
                                <li><i class="ti-power-off"></i> <a href="{{ route('user.logout') }}">Sign Out</a></li>
                            @else
                                <li><i class="ti-user"></i> <a href="{{ route('login.form') }}">Sign In</a> / <a href="{{ route('register.form') }}">Create Account</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="middle-inner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-3 col-md-3 col-12">
                    <div class="logo">
                        <a href="{{ route('home') }}" class="brand-wordmark">
                            @php
                                $logoCandidate = optional($settings)->logo ?: 'images/logo.png';
                                $resolvedLogo = file_exists(public_path(ltrim($logoCandidate, '/')))
                                    ? ltrim($logoCandidate, '/')
                                    : (file_exists(public_path('images/logo.png')) ? 'images/logo.png' : (file_exists(public_path('Logo.png')) ? 'Logo.png' : null));
                            @endphp
                            @if($resolvedLogo)
                                <img src="{{ asset($resolvedLogo) }}" alt="{{ config('app.name') }}" class="brand-logo-icon">
                            @else
                                <span class="brand-mark" aria-hidden="true">{{ $brandInitial }}</span>
                            @endif
                            <span>{{ config('app.name') }}</span>
                        </a>
                    </div>
                    <div class="search-top">
                        <div class="top-search"><a href="#0" aria-label="Toggle search"><i class="ti-search"></i></a></div>
                        <form class="search-form" method="GET" action="{{ route('product.search') }}">
                            <input type="search" placeholder="Search catalog..." name="search" value="{{ request('search') }}">
                            <button value="search" type="submit" aria-label="Search"><i class="ti-search"></i></button>
                        </form>
                    </div>
                    <div class="mobile-nav"></div>
                </div>

                <div class="col-lg-5 col-md-5 col-12">
                    <div class="search-bar-top">
                        <div class="search-bar position-relative">
                            <form method="GET" action="{{ route('product.search') }}" class="d-flex w-100" autocomplete="off">
                                <select name="category" id="headerSearchCategory" aria-label="Filter by category">
                                    <option value="">All Categories</option>
                                    @foreach($headerCategories as $cat)
                                        <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{ $cat->title }}</option>
                                    @endforeach
                                </select>
                                <input name="search" id="headerSearchInput" value="{{ request('search') }}" placeholder="Search products..." type="search" aria-label="Search products">
                                <button class="btnn" type="submit" aria-label="Search"><i class="ti-search"></i></button>
                            </form>
                            <div id="headerSearchSuggest" class="search-suggest-panel" role="listbox" aria-label="Product suggestions"></div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-4 col-12">
                    <div class="right-bar">
                        <div class="sinlge-bar">
                            @auth
                                @if(Auth::user()->role === 'admin')
                                    <a href="{{ route('admin') }}" class="single-icon" aria-label="Admin Dashboard">
                                        <i class="ti-layout-grid2"></i>
                                        <span class="action-label">Dashboard</span>
                                    </a>
                                @else
                                    <a href="{{ route('user') }}" class="single-icon" aria-label="My Account">
                                        <i class="ti-user"></i>
                                        <span class="action-label">Account</span>
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login.form') }}" class="single-icon" aria-label="Sign In">
                                    <i class="ti-user"></i>
                                    <span class="action-label">Sign In</span>
                                </a>
                            @endauth
                        </div>

                        <div class="sinlge-bar shopping">
                            <a href="{{ route('wishlist') }}" class="single-icon" aria-label="Saved items">
                                <i class="fa fa-heart-o"></i>
                                <span class="total-count">{{ (int) $wishlistItems->sum('quantity') }}</span>
                            </a>
                            @auth
                                <div class="shopping-item">
                                    <div class="dropdown-cart-header">
                                        <span>{{ $wishlistItems->count() }} Saved {{ \Illuminate\Support\Str::plural('Item', $wishlistItems->count()) }}</span>
                                        <a href="{{ route('wishlist') }}">View All</a>
                                    </div>
                                    <ul class="shopping-list">
                                        @forelse($wishlistItems as $data)
                                            @php
                                                $photo = $data->product ? explode(',', $data->product->photo) : [''];
                                                $title = optional($data->product)->title ?? 'Product';
                                                $slug = optional($data->product)->slug;
                                            @endphp
                                            <li>
                                                <a href="{{ route('wishlist-delete', $data->id) }}" class="remove" title="Remove item" aria-label="Remove {{ $title }}"><i class="fa fa-remove"></i></a>
                                                <a class="cart-img" href="{{ $slug ? route('product-detail', $slug) : '#' }}"><img src="{{ $photo[0] }}" alt="{{ $title }}"></a>
                                                <h4><a href="{{ $slug ? route('product-detail', $slug) : '#' }}">{{ $title }}</a></h4>
                                                <p class="quantity">{{ $data->quantity }} &times; <span class="amount">₱{{ number_format($data->price, 2) }}</span></p>
                                            </li>
                                        @empty
                                            <li class="text-center text-muted py-3">No saved items yet.</li>
                                        @endforelse
                                    </ul>
                                    <div class="bottom">
                                        <a href="{{ route('wishlist') }}" class="btn btn-brand animate w-100">Open Wishlist</a>
                                    </div>
                                </div>
                            @endauth
                        </div>

                        <div class="sinlge-bar shopping">
                            <a href="{{ route('cart') }}" class="single-icon" aria-label="Shopping bag">
                                <i class="ti-bag"></i>
                                <span class="bag-label">₱{{ number_format($cartSubtotal, 2) }}</span>
                                <span class="total-count">{{ (int) $cartItems->sum('quantity') }}</span>
                            </a>
                            <div class="shopping-item">
                                <div class="dropdown-cart-header">
                                    <span>Shopping Bag ({{ (int) $cartItems->sum('quantity') }})</span>
                                    <a href="{{ route('cart') }}">Edit Bag</a>
                                </div>
                                @if($cartItems->isNotEmpty())
                                    <div class="minicart-shipping-meter">
                                        @if($freeShippingRemaining > 0)
                                            Add <strong>₱{{ number_format($freeShippingRemaining, 2) }}</strong> more for free shipping
                                        @else
                                            <strong style="color:var(--brand);">Free standard shipping unlocked!</strong>
                                        @endif
                                        <div class="minicart-shipping-track">
                                            <div class="minicart-shipping-fill" style="width: {{ $freeShippingPct }}%;"></div>
                                        </div>
                                    </div>
                                @endif
                                <ul class="shopping-list">
                                    @forelse($cartItems as $data)
                                        @php
                                            $photo = $data->product ? explode(',', $data->product->photo) : [''];
                                            $title = optional($data->product)->title ?? 'Product';
                                            $slug = optional($data->product)->slug;
                                        @endphp
                                        <li>
                                            <a href="{{ route('cart-delete', $data->id) }}" class="remove" title="Remove item" aria-label="Remove {{ $title }}"><i class="fa fa-remove"></i></a>
                                            <a class="cart-img" href="{{ $slug ? route('product-detail', $slug) : '#' }}"><img src="{{ $photo[0] }}" alt="{{ $title }}"></a>
                                            <h4><a href="{{ $slug ? route('product-detail', $slug) : '#' }}">{{ $title }}</a></h4>
                                            <p class="quantity">{{ $data->quantity }} &times; <span class="amount">₱{{ number_format($data->price, 2) }}</span></p>
                                        </li>
                                    @empty
                                        <li class="text-center text-muted py-3">Your bag is empty.</li>
                                    @endforelse
                                </ul>
                                <div class="bottom">
                                    <div class="total">
                                        <span>Subtotal</span>
                                        <span class="total-amount">₱{{ number_format($cartSubtotal, 2) }}</span>
                                    </div>
                                    @if($cartItems->isNotEmpty())
                                        <a href="{{ route('checkout') }}" class="btn btn-brand animate w-100">Checkout</a>
                                    @else
                                        <a href="{{ route('product-grids') }}" class="btn animate w-100">Shop Products</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="header-inner">
        <div class="container">
            <div class="cat-nav-head">
                <nav class="navbar navbar-expand-lg p-0">
                    <div class="navbar-collapse">
                        <div class="nav-inner">
                            <ul class="nav main-menu menu navbar-nav">
                                <li class="{{ Request::is('/') ? 'active' : '' }}"><a href="{{ route('home') }}">Home</a></li>
                                <li class="{{ Request::is('product-grids') || Request::is('product-lists') || Request::is('product-cat/*') || Request::is('product-brand/*') || Request::is('product/search*') ? 'active' : '' }}"><a href="{{ route('product-grids') }}">Shop</a></li>
                                {{ Helper::getHeaderCategory() }}
                                <li class="{{ Request::is('blog*') ? 'active' : '' }}"><a href="{{ route('blog') }}">Blog</a></li>
                                <li class="{{ Request::is('about-us') ? 'active' : '' }}"><a href="{{ route('about-us') }}">About</a></li>
                                <li class="{{ Request::is('contact') ? 'active' : '' }}"><a href="{{ route('contact') }}">Contact</a></li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
</header>
