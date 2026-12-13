@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Set New Password')

@section('main-content')
<section class="auth-page-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-7 col-12">
                <div class="auth-card">
                    <div class="auth-card-header">
                        <span class="auth-kicker">Password Reset</span>
                        <h1>Set a new password</h1>
                        <p>Choose a new password for your account.</p>
                    </div>

                    <form class="auth-form" method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="auth-field">
                            <label for="email">Email address</label>
                            <input id="email" type="email" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus class="@error('email') is-invalid @enderror">
                            @error('email')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="password">New password</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password" minlength="6" class="@error('password') is-invalid @enderror">
                            @error('password')
                                <span class="auth-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="password-confirm">Confirm new password</label>
                            <input id="password-confirm" type="password" name="password_confirmation" required autocomplete="new-password" minlength="6">
                        </div>

                        <button type="submit" class="btn btn-brand w-100 auth-submit">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
