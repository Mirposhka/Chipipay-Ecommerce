@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Create Account')

@section('main-content')
<section class="auth-page-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-12">
                <div class="auth-card">
                    <div class="auth-card-header">
                        <span class="auth-kicker">{{ config('app.name') }}</span>
                        <h1>Create your account</h1>
                        <p>Save your cart, track orders, and check out faster.</p>
                    </div>

                    <form class="auth-form" method="post" action="{{ route('register.submit') }}">
                        @csrf
                        <div class="auth-field">
                            <label for="reg_name">Full name</label>
                            <input id="reg_name" type="text" name="name" autocomplete="name" placeholder="Your full name" required autofocus value="{{ old('name') }}" class="@error('name') is-invalid @enderror">
                            @error('name')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="reg_email">Email address</label>
                            <input id="reg_email" type="email" name="email" autocomplete="email" placeholder="you@example.com" required value="{{ old('email') }}" class="@error('email') is-invalid @enderror">
                            @error('email')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="reg_password">Password</label>
                            <div class="password-input-wrap">
                                <input id="reg_password" type="password" name="password" autocomplete="new-password" placeholder="At least 6 characters" minlength="6" required class="@error('password') is-invalid @enderror">
                                <button type="button" class="pw-toggle" data-target="#reg_password" aria-label="Show password">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            @error('password')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="reg_password_confirm">Confirm password</label>
                            <div class="password-input-wrap">
                                <input id="reg_password_confirm" type="password" name="password_confirmation" autocomplete="new-password" placeholder="Re-enter your password" minlength="6" required>
                                <button type="button" class="pw-toggle" data-target="#reg_password_confirm" aria-label="Show confirm password">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <button class="btn btn-brand w-100 auth-submit" type="submit">Create Account</button>
                    </form>

                    <div class="auth-card-footer">
                        Already have an account? <a href="{{ route('login.form') }}">Sign in</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
