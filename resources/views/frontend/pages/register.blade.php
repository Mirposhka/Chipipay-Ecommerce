@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Create Account')

@section('main-content')
<section class="auth-page-shell">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8 col-12">
                <div class="auth-card">
                    <div class="auth-card-header">
                        <span class="auth-kicker">New Customer</span>
                        <h1>Create your account</h1>
                        <p>Track orders, save favorites, and check out faster on every visit.</p>
                    </div>

                    <form class="auth-form" id="registerForm" method="post" action="{{route('register.submit')}}">
                        @csrf
                        <div class="auth-field">
                            <label for="reg_name">Full name</label>
                            <input id="reg_name" type="text" name="name" autocomplete="name" placeholder="Jane Doe" required autofocus value="{{old('name')}}" class="@error('name') is-invalid @enderror">
                            @error('name')
                                <span class="auth-error">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="reg_email">Email address</label>
                            <input id="reg_email" type="email" name="email" autocomplete="email" placeholder="you@example.com" required value="{{old('email')}}" class="@error('email') is-invalid @enderror">
                            @error('email')
                                <span class="auth-error">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="reg_password">Password</label>
                            <div class="password-input-wrap">
                                <input id="reg_password" type="password" name="password" autocomplete="new-password" placeholder="At least 6 characters" minlength="6" required class="@error('password') is-invalid @enderror">
                                <button type="button" class="pw-toggle" data-target="#reg_password" aria-label="Show password" aria-pressed="false">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            <div class="pw-strength" aria-live="polite">
                                <div class="pw-bars">
                                    <span class="pw-bar" data-step="1"></span>
                                    <span class="pw-bar" data-step="2"></span>
                                    <span class="pw-bar" data-step="3"></span>
                                </div>
                                <span id="pwStrengthLabel" class="pw-label">Minimum 6 characters</span>
                            </div>
                            @error('password')
                                <span class="auth-error">{{$message}}</span>
                            @enderror
                        </div>

                        <div class="auth-field">
                            <label for="reg_password_confirm">Confirm password</label>
                            <div class="password-input-wrap">
                                <input id="reg_password_confirm" type="password" name="password_confirmation" autocomplete="new-password" placeholder="Re-enter your password" minlength="6" required>
                                <button type="button" class="pw-toggle" data-target="#reg_password_confirm" aria-label="Show confirm password" aria-pressed="false">
                                    <i class="fa fa-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                            <span id="pwMatchHint" class="auth-hint" aria-live="polite"></span>
                        </div>

                        <button class="btn btn-brand w-100 auth-submit" type="submit">Create Account</button>
                    </form>

                    <div class="auth-card-footer">
                        Already have an account? <a href="{{route('login.form')}}">Sign in</a>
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
        min-height: 70vh;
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
    .pw-strength {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 8px;
    }
    .pw-bars {
        display: flex;
        gap: 4px;
        flex: 1;
    }
    .pw-bar {
        height: 4px;
        flex: 1;
        border-radius: 999px;
        background: var(--border);
        transition: background 0.15s ease;
    }
    .pw-bar.weak { background: var(--danger); }
    .pw-bar.fair { background: var(--promo); }
    .pw-bar.strong { background: var(--brand); }
    .pw-label { font-size: 12px; color: var(--subtle); white-space: nowrap; }
    .auth-error { display: block; font-size: 12.5px; color: var(--danger); margin-top: 5px; }
    .auth-hint { display: block; font-size: 12.5px; margin-top: 5px; min-height: 18px; }
    .auth-hint.mismatch { color: var(--danger); }
    .auth-hint.match { color: var(--brand); }
    .auth-submit { height: 46px; font-size: 14.5px; font-weight: 600; margin-top: 6px; }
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

        function checkStrength(pw) {
            var score = 0;
            if (pw.length >= 6) score++;
            if (pw.length >= 10 || (/[A-Z]/.test(pw) && /[0-9]/.test(pw))) score++;
            if (/[^A-Za-z0-9]/.test(pw) && pw.length >= 8) score++;
            var cls = score === 1 ? 'weak' : (score === 2 ? 'fair' : 'strong');
            var text = pw.length === 0 ? 'Minimum 6 characters' : (score === 0 ? 'Too short' : (score === 1 ? 'Fair' : (score === 2 ? 'Good' : 'Strong')));
            $('.pw-bar').removeClass('weak fair strong').each(function () {
                if (parseInt($(this).data('step'), 10) <= score) {
                    $(this).addClass(cls);
                }
            });
            $('#pwStrengthLabel').text(text);
        }

        function checkMatch() {
            var pw = $('#reg_password').val();
            var confirm = $('#reg_password_confirm').val();
            var $hint = $('#pwMatchHint');
            if (!confirm) {
                $hint.text('').removeClass('match mismatch');
                return true;
            }
            if (pw === confirm) {
                $hint.text('Passwords match').removeClass('mismatch').addClass('match');
                return true;
            }
            $hint.text('Passwords do not match').removeClass('match').addClass('mismatch');
            return false;
        }

        $('#reg_password').on('input', function () {
            checkStrength($(this).val());
            checkMatch();
        });
        $('#reg_password_confirm').on('input', checkMatch);

        $('#registerForm').on('submit', function (e) {
            if (!checkMatch()) {
                e.preventDefault();
                $('#reg_password_confirm').focus();
                return;
            }
            $(this).find('.auth-submit').prop('disabled', true).text('Creating account...');
        });
    });
</script>
@endpush