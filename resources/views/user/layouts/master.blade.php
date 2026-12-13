@extends('frontend.layouts.master')

@section('main-content')
    <div class="breadcrumbs">
        <div class="container">
            <div class="bread-inner">
                <ul class="bread-list">
                    <li><a href="{{ route('home') }}">Home<i class="ti-arrow-right"></i></a></li>
                    <li class="active">My Account</li>
                </ul>
            </div>
        </div>
    </div>

    <section class="account-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-12 mb-4 mb-lg-0">
                    <aside class="account-nav-card">
                        <div class="account-user-summary">
                            <img src="{{ Auth::user()->photo ?: asset('backend/img/avatar.png') }}" alt="{{ Auth::user()->name }}">
                            <div style="min-width: 0;">
                                <strong class="d-block text-truncate" style="font-size: 14px; color: var(--ink);">{{ Auth::user()->name }}</strong>
                                <span class="d-block text-truncate small text-muted">{{ Auth::user()->email }}</span>
                            </div>
                        </div>

                        <ul class="account-nav-list">
                            <li>
                                <a href="{{ route('user') }}" class="{{ request()->routeIs('user') ? 'is-active' : '' }}">
                                    <i class="fa fa-th-large"></i><span>Overview</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.order.index') }}" class="{{ request()->routeIs('user.order.*') ? 'is-active' : '' }}">
                                    <i class="fa fa-shopping-bag"></i><span>Orders</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('wishlist') }}">
                                    <i class="fa fa-heart-o"></i><span>Wishlist</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.productreview.index') }}" class="{{ request()->routeIs('user.productreview.*') ? 'is-active' : '' }}">
                                    <i class="fa fa-star-o"></i><span>My Reviews</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.post-comment.index') }}" class="{{ request()->routeIs('user.post-comment.*') ? 'is-active' : '' }}">
                                    <i class="fa fa-comments-o"></i><span>My Comments</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user-profile') }}" class="{{ request()->routeIs('user-profile') ? 'is-active' : '' }}">
                                    <i class="fa fa-user-o"></i><span>Profile</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.change.password.form') }}" class="{{ request()->routeIs('user.change.password.form') ? 'is-active' : '' }}">
                                    <i class="fa fa-lock"></i><span>Password</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('user.logout') }}" class="is-danger">
                                    <i class="fa fa-sign-out"></i><span>Sign Out</span>
                                </a>
                            </li>
                        </ul>
                    </aside>
                </div>

                <div class="col-lg-9 col-12">
                    @yield('account-content')
                </div>
            </div>
        </div>
    </section>
@endsection
