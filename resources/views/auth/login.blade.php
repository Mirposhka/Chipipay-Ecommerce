<!DOCTYPE html>
<html lang="en">
<head>
  @section('title', config('app.name') . ' | Admin Sign In')
  @include('backend.layouts.head')
  <style>
    body { background: #f8fafc; min-height: 100vh; display: flex; align-items: center; }
    .admin-auth-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 36px 32px; box-shadow: 0 4px 12px rgba(15,23,42,.06); }
    .admin-auth-card h1 { font-size: 22px; font-weight: 700; color: #0f172a; margin-bottom: 6px; }
    .admin-auth-card .form-control { height: 44px; border-radius: 8px; border-color: #cbd5e1; background: #f8fafc; }
    .admin-auth-card .form-control:focus { background: #fff; border-color: #0f766e; box-shadow: 0 0 0 3px rgba(15,118,110,.12); }
    .btn-admin-primary { background: #0f172a; border-color: #0f172a; color: #fff; height: 44px; border-radius: 8px; font-weight: 600; }
    .btn-admin-primary:hover { background: #1e293b; border-color: #1e293b; color: #fff; }
  </style>
</head>
<body>
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7 col-12">
        <div class="admin-auth-card">
          <div class="mb-4">
            <span class="small font-weight-bold text-uppercase" style="color:#0f766e;letter-spacing:.06em;">{{ config('app.name') }}</span>
            <h1 class="mt-1">Admin Sign In</h1>
            <p class="text-muted small mb-0">Sign in with your administrator credentials.</p>
          </div>

          <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
              <label for="exampleInputEmail" class="small font-weight-bold text-dark">Email address</label>
              <input type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" id="exampleInputEmail" placeholder="admin@example.com" required autocomplete="email" autofocus>
              @error('email')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
              @enderror
            </div>

            <div class="form-group">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label for="exampleInputPassword" class="small font-weight-bold text-dark mb-0">Password</label>
                @if (Route::has('password.request'))
                  <a class="small" style="color:#0f766e;" href="{{ route('password.request') }}">Forgot password?</a>
                @endif
              </div>
              <input type="password" class="form-control @error('password') is-invalid @enderror" id="exampleInputPassword" placeholder="Enter your password" name="password" required autocomplete="current-password">
              @error('password')
                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
              @enderror
            </div>

            <div class="form-group">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
              </div>
            </div>

            <button type="submit" class="btn btn-admin-primary btn-block">Sign In</button>
          </form>

          <div class="text-center mt-4 pt-3 border-top">
            <a class="small text-muted" href="{{ route('home') }}">&larr; Back to storefront</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
