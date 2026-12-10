@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Sign In')

@section('main-content')
<section class="auth-page-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8 col-12">
                <div class="auth-card">
                    <div class="auth-card-header">
                        <span class="auth-kicker">Account</span>
                        <h1>Welcome back</h1>
                        <p>Sign in to view orders, saved items, and speed through checkout.</p>
                    </div>

                    <form class="auth-form" id="loginForm" method="post" action="{{route('login.submit')}}">
                        @csrf
                        <div class="auth-field">
                            <label for="login_email">Email address</label>
                            <input id="login_email" type="email" name="email" autocomplete="email" placeholder="you@example.com" required autofocus value="{{old('email')}}" class="@error('email') is-invalid @enderror">
                            @error('email')
                                <span class="auth-error">{{$message}}</span>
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
                                <button type="button" class="pw-toggle" data-target="#login_password" aria-label="Show password" aria-pressed="false">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            @error('password')
                                <span class="auth-error">{{$message}}</span>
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
                        Don't have an account? <a href="{{route('register.form')}}">Create account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('styles')
<style>
    .auth-page-shell {
        background: var(--surface);
        padding: 64px 0 80px;
        min-height: 68vh;
        display: flex;
        align-items: center;
    }
    .auth-card {
        background: #ffffff;
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 36px 32px;
        box-shadow: var(--shadow-sm);
    }
    .auth-kicker {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.06em;
        color: var(--brand);
        margin-bottom: 8px;
    }
    .auth-card-header h1 {
        font-size: 26px;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--ink);
        margin-bottom: 6px;
    }
    .auth-card-header p {
        font-size: 14px;
        color: var(--muted);
        margin-bottom: 24px;
    }
    .auth-field { margin-bottom: 18px; }
    .auth-field label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: var(--ink);
        margin-bottom: 6px;
    }
    .auth-field input[type="email"],
    .auth-field input[type="password"],
    .auth-field input[type="text"] {
        width: 100%;
        height: 46px;
        padding: 0 14px;
        background: var(--surface);
        border: 1px solid var(--border-strong);
        border-radius: var(--radius-sm);
        font-size: 14px;
        color: var(--ink);
        transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
    }
    .auth-field input:focus {
        background: #ffffff;
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12);
    }
    .auth-field input.is-invalid { border-color: var(--danger); }
    .password-input-wrap { position: relative; }
    .password-input-wrap input { padding-right: 44px; }
    .pw-toggle {
        position: absolute;
        right: 6px;
        top: 50%;
        transform: translateY(-50%);
        width: 34px;
        height: 34px;
        border: none;
        background: transparent;
        color: var(--subtle);
        border-radius: var(--radius-sm);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }
    .pw-toggle:hover { color: var(--ink); background: var(--surface-alt); }
    .auth-inline-link {
        font-size: 12.5px;
        font-weight: 500;
        color: var(--brand);
    }
    .auth-inline-link:hover { color: var(--brand-hover); text-decoration: underline; }
    .auth-error {
        display: block;
        font-size: 12.5px;
        color: var(--danger);
        margin-top: 5px;
    }
    .auth-remember { margin: 4px 0 22px; }
    .auth-remember label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13.5px;
        color: var(--muted);
        cursor: pointer;
        margin: 0;
    }
    .auth-remember input { width: 16px; height: 16px; accent-color: var(--brand); }
    .auth-submit { height: 46px; font-size: 14.5px; font-weight: 600; }
    .auth-card-footer {
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1px solid var(--border);
        text-align: center;
        font-size: 13.5px;
        color: var(--muted);
    }
    .auth-card-footer a { font-weight: 600; color: var(--brand); }
    .auth-card-footer a:hover { color: var(--brand-hover); text-decoration: underline; }
    @media (max-width: 575px) {
        .auth-page-shell { padding: 36px 0 48px; }
        .auth-card { padding: 26px 20px; }
    }
</style>
@endpush

@push('scripts')
<script>
    $(function () {
        $('.pw-toggle').on('click', function () {
            var $input = $($(this).data('target'));
            var showing = $input.attr('type') === 'text';
            $input.attr('type', showing ? 'password' : 'text');
            $(this).attr('aria-pressed', String(!showing)).attr('aria-label', showing ? 'Show password' : 'Hide password');
            $(this).find('i').toggleClass('fa-eye fa-eye-slash');
        });
        $('#loginForm').on('submit', function () {
            $(this).find('.auth-submit').prop('disabled', true).text('Signing in...');
        });
    });
</script>
@endpush