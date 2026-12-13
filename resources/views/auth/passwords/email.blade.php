@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Reset Password')

@section('main-content')
<section class="auth-page-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-12">
                <div class="auth-card">
                    <div class="auth-card-header">
                        <span class="auth-kicker">Password Recovery</span>
                        <h1>Forgot your password?</h1>
                        <p>Enter your account email and we will send a reset link.</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success mb-3" role="status">{{ session('status') }}</div>
                    @endif

                    <form class="auth-form" method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="auth-field">
                            <label for="reset_email">Email address</label>
                            <input id="reset_email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="email" autofocus class="@error('email') is-invalid @enderror">
                            @error('email')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-brand w-100 auth-submit">Send Reset Link</button>
                    </form>

                    <div class="auth-card-footer">
                        Remembered your password? <a href="{{ route('login.form') }}">Back to sign in</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
