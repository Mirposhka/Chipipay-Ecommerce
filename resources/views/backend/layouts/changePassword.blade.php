@extends('backend.layouts.master')
@section('title', config('app.name') . ' | Change Password')
@section('main-content')
<div class="container-fluid pb-4">
    <div class="row justify-content-center">
        <div class="col-lg-7 col-12">
            @include('backend.layouts.notification')
            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between">
                    <h5 class="m-0">Change Administrator Password</h5>
                    <a href="{{ route('admin-profile') }}" class="btn btn-outline-neutral btn-sm">&larr; Profile</a>
                </div>
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0 pl-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('change.password') }}">
                        @csrf
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input id="current_password" type="password" class="form-control" name="current_password" autocomplete="current-password" required>
                        </div>
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input id="new_password" type="password" class="form-control" name="new_password" autocomplete="new-password" minlength="6" placeholder="Minimum 6 characters" required>
                        </div>
                        <div class="form-group">
                            <label for="new_confirm_password">Confirm New Password</label>
                            <input id="new_confirm_password" type="password" class="form-control" name="new_confirm_password" autocomplete="new-password" minlength="6" required>
                        </div>
                        <div class="d-flex justify-content-end pt-2">
                            <button type="submit" class="btn btn-primary">Update Password</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection