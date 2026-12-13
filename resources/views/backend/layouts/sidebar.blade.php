@php
    $pendingOrdersCount = \App\Models\Order::whereIn('status', ['new', 'process'])->count();
    $unreadInquiriesCount = Helper::messageList()->count();
    $sidebarSettings = Helper::settings();
    $sidebarLogoCandidate = optional($sidebarSettings)->logo ?: 'images/logo.png';
    $sidebarLogo = file_exists(public_path(ltrim($sidebarLogoCandidate, '/')))
        ? ltrim($sidebarLogoCandidate, '/')
        : (file_exists(public_path('images/logo.png')) ? 'images/logo.png' : null);
@endphp
<ul class="navbar-nav bg-slate-900 sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-start px-3" href="{{ route('admin') }}">
        @if($sidebarLogo)
            <img src="{{ asset($sidebarLogo) }}" alt="{{ config('app.name') }}" style="width: 34px; height: 34px; object-fit: contain; flex-shrink: 0;">
        @else
            <span class="sidebar-brand-mark">{{ strtoupper(substr(config('app.name', 'C'), 0, 1)) }}</span>
        @endif
        <div class="sidebar-brand-text mx-2 text-left">
            {{ config('app.name') }}
            <small class="d-block" style="font-size: 10px; font-weight: 600; color: #8A8279; letter-spacing: 0.06em; text-transform: uppercase;">Admin</small>
        </div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->routeIs('admin') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('admin') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Overview</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Commerce</div>

    <li class="nav-item {{ request()->routeIs('order.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('order.index') }}">
            <i class="fas fa-fw fa-shopping-bag"></i>
            <span>Orders</span>
            @if($pendingOrdersCount > 0)
                <span class="sidebar-badge">{{ $pendingOrdersCount }}</span>
            @endif
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('product.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('product.index') }}">
            <i class="fas fa-fw fa-cubes"></i>
            <span>Products</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('category.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('category.index') }}">
            <i class="fas fa-fw fa-sitemap"></i>
            <span>Categories</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('brand.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('brand.index') }}">
            <i class="fas fa-fw fa-tag"></i>
            <span>Brands</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('shipping.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('shipping.index') }}">
            <i class="fas fa-fw fa-truck"></i>
            <span>Shipping</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('coupon.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('coupon.index') }}">
            <i class="fas fa-fw fa-ticket-alt"></i>
            <span>Coupons</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('review.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('review.index') }}">
            <i class="fas fa-fw fa-star"></i>
            <span>Reviews</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Content</div>

    <li class="nav-item {{ request()->routeIs('banner.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('banner.index') }}">
            <i class="fas fa-fw fa-image"></i>
            <span>Banners</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('post.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('post.index') }}">
            <i class="fas fa-fw fa-newspaper"></i>
            <span>Blog Posts</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('post-category.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('post-category.index') }}">
            <i class="fas fa-fw fa-folder"></i>
            <span>Post Categories</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('post-tag.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('post-tag.index') }}">
            <i class="fas fa-fw fa-tags"></i>
            <span>Post Tags</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('comment.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('comment.index') }}">
            <i class="fas fa-fw fa-comments"></i>
            <span>Comments</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('file-manager') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('file-manager') }}">
            <i class="fas fa-fw fa-photo-video"></i>
            <span>Media</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="sidebar-heading">System</div>

    <li class="nav-item {{ request()->routeIs('message.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('message.index') }}">
            <i class="fas fa-fw fa-inbox"></i>
            <span>Inquiries</span>
            @if($unreadInquiriesCount > 0)
                <span class="sidebar-badge">{{ $unreadInquiriesCount }}</span>
            @endif
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('users.index') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Users</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('settings') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('settings') }}">
            <i class="fas fa-fw fa-cog"></i>
            <span>Settings</span>
        </a>
    </li>

</ul>
