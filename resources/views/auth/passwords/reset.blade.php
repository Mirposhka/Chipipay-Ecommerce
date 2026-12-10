@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Set New Password')

@section('main-content')
<section style="background:var(--surface);padding:64px 0 80px;min-height:66vh;display:flex;align-items:center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8 col-12">
                <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);padding:36px 32px;box-shadow:var(--shadow-sm);">
                    <span style="display:inline-block;font-size:11.5px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--brand);margin-bottom:8px;">Password Reset</span>
                    <h1 style="font-size:24px;font-weight:700;color:var(--ink);margin-bottom:6px;">Set a new password</h1>
                    <p style="font-size:14px;color:var(--muted);margin-bottom:24px;">Choose a strong password for your account.</p>

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="form-group mb-3">
                            <label for="email" style="font-size:13px;font-weight:600;color:var(--ink);">Email address</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ $email ?? old('email') }}" required autocomplete="email" autofocus style="height:46px;background:var(--surface);border-color:var(--border-strong);border-radius:var(--radius-sm);">
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="password" style="font-size:13px;font-weight:600;color:var(--ink);">New password</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="new-password" minlength="6" style="height:46px;background:var(--surface);border-color:var(--border-strong);border-radius:var(--radius-sm);">
                            @error('password')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="password-confirm" style="font-size:13px;font-weight:600;color:var(--ink);">Confirm new password</label>
                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required autocomplete="new-password" minlength="6" style="height:46px;background:var(--surface);border-color:var(--border-strong);border-radius:var(--radius-sm);">
                        </div>

                        <button type="submit" class="btn btn-brand w-100" style="height:46px;font-weight:600;">Update Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
