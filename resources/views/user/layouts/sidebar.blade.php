<ul class="navbar-nav bg-slate-900 sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{route('user')}}">
      <div class="sidebar-brand-icon">
        <i class="fas fa-user-circle"></i>
      </div>
      <div class="sidebar-brand-text mx-3">Account</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item {{ request()->routeIs('user') ? 'active' : '' }}">
      <a class="nav-link" href="{{route('user')}}">
        <i class="fas fa-fw fa-tachometer-alt"></i>
        <span>Dashboard</span></a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Shopping</div>

    <li class="nav-item {{ request()->routeIs('user.order.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{route('user.order.index')}}">
            <i class="fas fa-shopping-bag"></i>
            <span>Orders</span>
        </a>
    </li>

    <li class="nav-item {{ request()->routeIs('user.productreview.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{route('user.productreview.index')}}">
            <i class="fas fa-star"></i>
            <span>Reviews</span></a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Community</div>

    <li class="nav-item {{ request()->routeIs('user.post-comment.*') ? 'active' : '' }}">
      <a class="nav-link" href="{{route('user.post-comment.index')}}">
          <i class="fas fa-comments"></i>
          <span>Comments</span>
      </a>
    </li>

    <div class="text-center d-none d-md-inline">
      <button class="rounded-circle border-0" id="sidebarToggle" aria-label="Toggle sidebar"></button>
    </div>

</ul>