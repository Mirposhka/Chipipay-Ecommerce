@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Reset Password')

@section('main-content')
<section style="background:var(--surface);padding:64px 0 80px;min-height:66vh;display:flex;align-items:center;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5 col-md-8 col-12">
                <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);padding:36px 32px;box-shadow:var(--shadow-sm);">
                    <span style="display:inline-block;font-size:11.5px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--brand);margin-bottom:8px;">Password Recovery</span>
                    <h1 style="font-size:24px;font-weight:700;color:var(--ink);margin-bottom:6px;">Forgot your password?</h1>
                    <p style="font-size:14px;color:var(--muted);margin-bottom:24px;">Enter the email address linked to your account and we will send you a reset link.</p>

                    @if (session('status'))
                        <div class="alert alert-success" role="status">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="form-group mb-4">
                            <label for="reset_email" style="font-size:13px;font-weight:600;color:var(--ink);">Email address</label>
                            <input id="reset_email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="email" autofocus class="form-control @error('email') is-invalid @enderror" style="height:46px;background:var(--surface);border-color:var(--border-strong);border-radius:var(--radius-sm);">
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-brand w-100" style="height:46px;font-weight:600;">Send Reset Link</button>
                    </form>

                    <div class="text-center mt-4 pt-3 border-top" style="font-size:13.5px;color:var(--muted);">
                        Remembered your password? <a href="{{ route('login.form') }}" style="font-weight:600;color:var(--brand);">Back to sign in</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
