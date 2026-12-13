<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top">

    <!-- Sidebar Toggle (Topbar) -->
    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-2" aria-label="Toggle navigation">
      <i class="fa fa-bars"></i>
    </button>

    <!-- Topbar Navbar -->
    <ul class="navbar-nav ml-auto align-items-center">

      <!-- Quick Create Dropdown -->
      <li class="nav-item dropdown no-arrow mx-1 d-none d-md-block">
        <a class="topbar-quick-btn dropdown-toggle" href="#" id="quickCreateDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <i class="fas fa-plus fa-xs"></i>
          <span>New</span>
        </a>
        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="quickCreateDropdown">
          <a class="dropdown-item" href="{{ route('product.create') }}"><i class="fas fa-cube fa-sm fa-fw mr-2 text-muted"></i> New Product</a>
          <a class="dropdown-item" href="{{ route('category.create') }}"><i class="fas fa-sitemap fa-sm fa-fw mr-2 text-muted"></i> New Category</a>
          <a class="dropdown-item" href="{{ route('coupon.create') }}"><i class="fas fa-ticket-alt fa-sm fa-fw mr-2 text-muted"></i> New Coupon</a>
          <a class="dropdown-item" href="{{ route('banner.create') }}"><i class="fas fa-image fa-sm fa-fw mr-2 text-muted"></i> New Hero Banner</a>
          <a class="dropdown-item" href="{{ route('post.create') }}"><i class="fas fa-newspaper fa-sm fa-fw mr-2 text-muted"></i> New Journal Post</a>
        </div>
      </li>

      <li class="nav-item mx-1">
        <a class="topbar-store-pill" href="{{route('home')}}" target="_blank" rel="noopener">
          <i class="fas fa-external-link-alt fa-xs text-muted"></i>
          <span class="d-none d-md-inline">Storefront</span>
        </a>
      </li>

      <!-- Nav Item - Alerts -->
      <li class="nav-item dropdown no-arrow mx-1">
       @include('backend.notification.show')
      </li>

      <!-- Nav Item - Messages -->
      <li class="nav-item dropdown no-arrow mx-1" id="messageT" data-url="{{route('messages.five')}}">
        @include('backend.message.message')
      </li>

      <div class="topbar-divider d-none d-sm-block"></div>

      <!-- Nav Item - User Information -->
      <li class="nav-item dropdown no-arrow">
        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
          <span class="mr-2 d-none d-lg-inline text-gray-800 small font-weight-bold">{{Auth()->user()->name}}</span>
          @if(Auth()->user()->photo)
            <img class="img-profile rounded-circle" src="{{Auth()->user()->photo}}" alt="{{Auth()->user()->name}}" style="object-fit: cover; border: 1px solid var(--border);">
          @else
            <img class="img-profile rounded-circle" src="{{asset('backend/img/avatar.png')}}" alt="{{Auth()->user()->name}}" style="object-fit: cover; border: 1px solid var(--border);">
          @endif
        </a>
        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
          <a class="dropdown-item" href="{{route('admin-profile')}}">
            <i class="fas fa-user fa-sm fa-fw mr-2 text-muted"></i> Profile
          </a>
          <a class="dropdown-item" href="{{route('change.password.form')}}">
            <i class="fas fa-key fa-sm fa-fw mr-2 text-muted"></i> Change Password
          </a>
          <a class="dropdown-item" href="{{route('settings')}}">
            <i class="fas fa-cog fa-sm fa-fw mr-2 text-muted"></i> Store Settings
          </a>
          <div class="dropdown-divider"></div>
          <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2"></i> {{ __('Sign Out') }}
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
              @csrf
          </form>
        </div>
      </li>

    </ul>

  </nav>
