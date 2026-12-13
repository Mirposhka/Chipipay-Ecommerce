@extends('user.layouts.master')
@section('title', config('app.name') . ' | My Profile')

@section('account-content')
    <div class="account-card">
        <div class="account-card-header">
            <h5>Profile Details</h5>
            <a href="{{ route('user.change.password.form') }}" class="btn btn-outline-neutral btn-sm"><i class="fa fa-lock mr-1"></i> Change Password</a>
        </div>
        <div class="account-card-body">
            <form method="POST" action="{{ route('user-profile-update', $profile->id) }}">
                @csrf
                <div class="form-group">
                    <label for="inputTitle" class="font-weight-bold small">Full Name</label>
                    <input id="inputTitle" type="text" name="name" placeholder="Your full name" value="{{ old('name', $profile->name) }}" class="form-control" required>
                    @error('name')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="inputEmail" class="font-weight-bold small">Email Address</label>
                    <input id="inputEmail" disabled type="email" value="{{ $profile->email }}" class="form-control">
                    <small class="text-muted">Order confirmations and receipts are sent to this address.</small>
                </div>

                <div class="form-group">
                    <label for="thumbnail" class="font-weight-bold small">Profile Photo URL <span class="text-muted font-weight-normal">(optional)</span></label>
                    <input id="thumbnail" class="form-control" type="text" name="photo" value="{{ old('photo', $profile->photo) }}" placeholder="https://... or /storage/...">
                    @error('photo')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn btn-brand">Save Profile</button>
            </form>
        </div>
    </div>
@endsection
