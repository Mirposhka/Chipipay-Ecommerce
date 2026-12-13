@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Sign In')

@section('main-content')
<section class="auth-page-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-12">
                <div class="auth-card">
                    <div class="auth-card-header">
                        <span class="auth-kicker">{{ config('app.name') }}</span>
                        <h1>Welcome back</h1>
                        <p>Sign in with your account email and password.</p>
                    </div>

                    <form class="auth-form" method="post" action="{{ route('login.submit') }}">
                        @csrf
                        <div class="auth-field">
                            <label for="login_email">Email address</label>
                            <input id="login_email" type="email" name="email" autocomplete="email" placeholder="you@example.com" required autofocus value="{{ old('email') }}" class="@error('email') is-invalid @enderror">
                            @error('email')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="login_password" class="mb-0">Password</label>
                                @if (Route::has('password.request'))
                                    <a class="auth-inline-link" href="{{ route('password.request') }}">Forgot password?</a>
                                @endif
                            </div>
                            <div class="password-input-wrap">
                                <input id="login_password" type="password" name="password" autocomplete="current-password" placeholder="Enter your password" required class="@error('password') is-invalid @enderror">
                                <button type="button" class="pw-toggle" data-target="#login_password" aria-label="Show password">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            @error('password')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="auth-remember">
                            <label for="remember">
                                <input name="remember" id="remember" type="checkbox" value="1" {{ old('remember') ? 'checked' : '' }}>
                                <span>Keep me signed in</span>
                            </label>
                        </div>

                        <button class="btn btn-brand w-100 auth-submit" type="submit">Sign In</button>
                    </form>

                    <div class="auth-card-footer">
                        New here? <a href="{{ route('register.form') }}">Create an account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
