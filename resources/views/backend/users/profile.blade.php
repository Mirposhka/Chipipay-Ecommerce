@extends('backend.layouts.master')

@section('title', config('app.name') . ' | Admin Profile')

@section('main-content')
<div class="container-fluid pb-4">
  @include('backend.layouts.notification')
  <div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
      <h5 class="m-0">Administrator Profile</h5>
      <a href="{{ route('change.password.form') }}" class="btn btn-outline-neutral btn-sm"><i class="fas fa-key mr-1"></i> Change Password</a>
    </div>
    <div class="card-body">
      <div class="row">
        <div class="col-lg-4 mb-4 mb-lg-0">
          <div class="portal-profile-card">
            <img class="portal-profile-avatar" src="{{ $profile->photo ?: asset('backend/img/avatar.png') }}" alt="{{ $profile->name }}">
            <h5 class="font-weight-bold mb-1">{{ $profile->name }}</h5>
            <p class="text-muted small mb-2">{{ $profile->email }}</p>
            <span class="badge badge-primary text-uppercase">{{ $profile->role }}</span>
          </div>
        </div>
        <div class="col-lg-8">
          <form method="POST" action="{{route('profile-update',$profile->id)}}">
            @csrf
            <div class="form-group">
              <label for="inputTitle">Display Name</label>
              <input id="inputTitle" type="text" name="name" placeholder="Enter name" value="{{ old('name', $profile->name) }}" class="form-control" required>
              @error('name')
                <span class="text-danger small">{{$message}}</span>
              @enderror
            </div>

            <div class="form-group">
              <label for="inputEmail">Email Address</label>
              <input id="inputEmail" disabled type="email" value="{{$profile->email}}" class="form-control">
              <small class="text-muted">Primary login email cannot be changed here.</small>
            </div>

            <div class="form-group">
              <label for="thumbnail">Avatar Photo</label>
              <div class="input-group">
                <span class="input-group-prepend">
                  <a id="lfm" data-input="thumbnail" data-preview="holder" class="btn btn-outline-neutral">
                    <i class="fas fa-image mr-1"></i> Choose
                  </a>
                </span>
                <input id="thumbnail" class="form-control" type="text" name="photo" value="{{ old('photo', $profile->photo) }}" placeholder="/storage/photos/...">
              </div>
              @error('photo')
                <span class="text-danger small">{{$message}}</span>
              @enderror
            </div>

            <div class="pt-2">
              <button type="submit" class="btn btn-primary">Save Profile</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="/vendor/laravel-filemanager/js/stand-alone-button.js"></script>
<script>
    $('#lfm').filemanager('image');
</script>
@endpush