@php
    $settings = Helper::settings();
    $headerCategories = Helper::getAllCategory();
    $wishlistItems = Helper::getAllProductFromWishlist();
    $cartItems = Helper::getAllProductFromCart();
@endphp
<header class="header shop">
    <!-- Topbar -->
    <div class="topbar">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="top-left">
                        <ul class="list-main">
                            @if(optional($settings)->phone)
                                <li><i class="ti-headphone-alt"></i><a href="tel:{{$settings->phone}}">{{$settings->phone}}</a></li>
                            @endif
                            @if(optional($settings)->email)
                                <li><i class="ti-email"></i><a href="mailto:{{$settings->email}}">{{$settings->email}}</a></li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 col-12">
                    <div class="right-content">
                        <ul class="list-main">
                            <li><i class="fa fa-truck"></i> <a href="{{route('order.track')}}">Track Order</a></li>
                            @auth
                                @if(Auth::user()->role === 'admin')
                                    <li><i class="ti-user"></i> <a href="{{route('admin')}}">Dashboard</a></li>
                                @else
                                    <li><i class="ti-user"></i> <a href="{{route('user')}}">Account</a></li>
                                @endif
                                <li><i class="ti-power-off"></i> <a href="{{route('user.logout')}}">Sign Out</a></li>
                            @else
                                <li><i class="fa fa-sign-in"></i><a href="{{route('login.form')}}">Sign In</a> / <a href="{{route('register.form')}}">Register</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Topbar -->
    <div class="middle-inner">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-3 col-md-3 col-12">
                    <div class="logo">
                        <a href="{{route('home')}}" class="brand-wordmark">
                            @php
                                $logoPath = optional($settings)->logo;
                                $hasRealLogo = $logoPath && file_exists(public_path(ltrim($logoPath, '/')));
                            @endphp
                            @if($hasRealLogo)
                                <img src="{{ asset($logoPath) }}" alt="{{ config('app.name') }}">
                            @else
                                <span class="brand-dot" aria-hidden="true"></span>
                                <span>{{ config('app.name') }}</span>
                            @endif
                        </a>
                    </div>
                    <!-- Mobile Search Form -->
                    <div class="search-top">
                        <div class="top-search"><a href="#0" aria-label="Toggle search"><i class="ti-search"></i></a></div>
                        <div class="search-top">
                            <form class="search-form" method="POST" action="{{route('product.search')}}">
                                @csrf
                                <input type="search" placeholder="Search products..." name="search">
                                <button value="search" type="submit" aria-label="Search"><i class="ti-search"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="mobile-nav"></div>
                </div>
                <div class="col-lg-7 col-md-6 col-12">
                    <div class="search-bar-top">
                        <div class="search-bar">
                            <form method="POST" action="{{route('product.search')}}" class="d-flex w-100">
                                @csrf
                                <select name="category" aria-label="Filter by category">
                                    <option value="">All Categories</option>
                                    @foreach($headerCategories as $cat)
                                        <option value="{{$cat->slug}}" {{ request('category') == $cat->slug ? 'selected' : '' }}>{{$cat->title}}</option>
                                    @endforeach
                                </select>
                                <input name="search" value="{{ request('search') }}" placeholder="Search products..." type="search" aria-label="Search products">
                                <button class="btnn" type="submit" aria-label="Search"><i class="ti-search"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-12">
                    <div class="right-bar">
                        <div class="sinlge-bar shopping">
                            <a href="{{route('wishlist')}}" class="single-icon" aria-label="Wishlist">
                                <i class="fa fa-heart-o"></i>
                                <span class="total-count">{{ (int) $wishlistItems->sum('quantity') }}</span>
                            </a>
                            @auth
                                <div class="shopping-item">
                                    <div class="dropdown-cart-header">
                                        <span>{{$wishlistItems->count()}} {{ \Illuminate\Support\Str::plural('Item', $wishlistItems->count()) }}</span>
                                        <a href="{{route('wishlist')}}">View Wishlist</a>
                                    </div>
                                    <ul class="shopping-list">
                                        @forelse($wishlistItems as $data)
                                            @php
                                                $photo = $data->product ? explode(',', $data->product->photo) : [''];
                                                $title = optional($data->product)->title ?? 'Product';
                                                $slug = optional($data->product)->slug;
                                            @endphp
                                            <li>
                                                <a href="{{route('wishlist-delete', $data->id)}}" class="remove" title="Remove item" aria-label="Remove {{$title}}"><i class="fa fa-remove"></i></a>
                                                <a class="cart-img" href="{{ $slug ? route('product-detail', $slug) : '#' }}"><img src="{{$photo[0]}}" alt="{{$title}}"></a>
                                                <h4><a href="{{ $slug ? route('product-detail', $slug) : '#' }}">{{$title}}</a></h4>
                                                <p class="quantity">{{$data->quantity}} x <span class="amount">${{number_format($data->price, 2)}}</span></p>
                                            </li>
                                        @empty
                                            <li class="text-center text-muted py-3">Your wishlist is empty.</li>
                                        @endforelse
                                    </ul>
                                    <div class="bottom">
                                        <div class="total">
                                            <span>Total</span>
                                            <span class="total-amount">${{number_format((float) $wishlistItems->sum('amount'), 2)}}</span>
                                        </div>
                                        <a href="{{route('wishlist')}}" class="btn animate">Open Wishlist</a>
                                    </div>
                                </div>
                            @endauth
                        </div>

                        <div class="sinlge-bar shopping">
                            <a href="{{route('cart')}}" class="single-icon" aria-label="Shopping cart">
                                <i class="ti-bag"></i>
                                <span class="total-count">{{ (int) $cartItems->sum('quantity') }}</span>
                            </a>
                            @auth
                                <div class="shopping-item">
                                    <div class="dropdown-cart-header">
                                        <span>{{$cartItems->count()}} {{ \Illuminate\Support\Str::plural('Item', $cartItems->count()) }}</span>
                                        <a href="{{route('cart')}}">View Cart</a>
                                    </div>
                                    <ul class="shopping-list">
                                        @forelse($cartItems as $data)
                                            @php
                                                $photo = $data->product ? explode(',', $data->product->photo) : [''];
                                                $title = optional($data->product)->title ?? 'Product';
                                                $slug = optional($data->product)->slug;
                                            @endphp
                                            <li>
                                                <a href="{{route('cart-delete', $data->id)}}" class="remove" title="Remove item" aria-label="Remove {{$title}}"><i class="fa fa-remove"></i></a>
                                                <a class="cart-img" href="{{ $slug ? route('product-detail', $slug) : '#' }}"><img src="{{$photo[0]}}" alt="{{$title}}"></a>
                                                <h4><a href="{{ $slug ? route('product-detail', $slug) : '#' }}">{{$title}}</a></h4>
                                                <p class="quantity">{{$data->quantity}} x <span class="amount">${{number_format($data->price, 2)}}</span></p>
                                            </li>
                                        @empty
                                            <li class="text-center text-muted py-3">Your cart is empty.</li>
                                        @endforelse
                                    </ul>
                                    <div class="bottom">
                                        <div class="total">
                                            <span>Total</span>
                                            <span class="total-amount">${{number_format((float) $cartItems->sum('amount'), 2)}}</span>
                                        </div>
                                        @if($cartItems->isNotEmpty())
                                            <a href="{{route('checkout')}}" class="btn animate">Checkout</a>
                                        @else
                                            <a href="{{route('product-grids')}}" class="btn animate">Shop Now</a>
                                        @endif
                                    </div>
                                </div>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Header Inner -->
    <div class="header-inner">
        <div class="container">
            <div class="cat-nav-head">
                <div class="row">
                    <div class="col-lg-12 col-12">
                        <div class="menu-area">
                            <nav class="navbar navbar-expand-lg">
                                <div class="navbar-collapse">
                                    <div class="nav-inner">
                                        <ul class="nav main-menu menu navbar-nav">
                                            <li class="{{ Request::is('/') ? 'active' : '' }}"><a href="{{route('home')}}">Home</a></li>
                                            <li class="{{ Request::is('about-us') ? 'active' : '' }}"><a href="{{route('about-us')}}">About</a></li>
                                            <li class="{{ Request::is('product-grids') || Request::is('product-lists') || Request::is('product-cat/*') || Request::is('product-brand/*') ? 'active' : '' }}"><a href="{{route('product-grids')}}">Products</a></li>
                                            {{ Helper::getHeaderCategory() }}
                                            <li class="{{ Request::is('blog*') ? 'active' : '' }}"><a href="{{route('blog')}}">Blog</a></li>
                                            <li class="{{ Request::is('contact') ? 'active' : '' }}"><a href="{{route('contact')}}">Contact</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--/ End Header Inner -->
</header>