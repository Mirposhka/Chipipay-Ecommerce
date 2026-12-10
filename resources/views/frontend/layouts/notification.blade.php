@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show text-center site-alert" role="status">
        <span>{{ session('success') }}</span>
        <button type="button" class="close" data-dismiss="alert" aria-label="Dismiss">&times;</button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show text-center site-alert" role="alert">
        <span>{{ session('error') }}</span>
        <button type="button" class="close" data-dismiss="alert" aria-label="Dismiss">&times;</button>
    </div>
@endif