@extends('user.layouts.master')
@section('title', config('app.name') . ' | Change Password')

@section('account-content')
    <div class="account-card">
        <div class="account-card-header">
            <h5>Change Password</h5>
            <a href="{{ route('user-profile') }}" class="btn btn-outline-neutral btn-sm">&larr; Profile</a>
        </div>
        <div class="account-card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0 pl-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('user.change.password') }}">
                @csrf
                <div class="form-group">
                    <label for="current_password" class="font-weight-bold small">Current Password</label>
                    <input id="current_password" type="password" class="form-control" name="current_password" autocomplete="current-password" required>
                </div>
                <div class="form-group">
                    <label for="new_password" class="font-weight-bold small">New Password</label>
                    <input id="new_password" type="password" class="form-control" name="new_password" autocomplete="new-password" minlength="6" placeholder="Minimum 6 characters" required>
                </div>
                <div class="form-group">
                    <label for="new_confirm_password" class="font-weight-bold small">Confirm New Password</label>
                    <input id="new_confirm_password" type="password" class="form-control" name="new_confirm_password" autocomplete="new-password" minlength="6" required>
                </div>
                <button type="submit" class="btn btn-brand">Update Password</button>
            </form>
        </div>
    </div>
@endsection
