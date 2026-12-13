@extends('backend.layouts.master')
@section('title', config('app.name') . ' | Inquiry Details')
@section('main-content')
<div class="card">
  <div class="card-header d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
    <div class="d-flex align-items-center" style="gap: 10px;">
      <a href="{{ route('message.index') }}" class="btn btn-outline-neutral btn-sm">&larr; All Inquiries</a>
      <h6 class="m-0">Customer Inquiry</h6>
    </div>
    @if($message && $message->email)
      <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: ' . $message->subject) }}" class="btn btn-primary btn-sm">
        <i class="fas fa-reply mr-1"></i> Reply via Email
      </a>
    @endif
  </div>
  <div class="card-body">
    @if($message)
      <div class="d-flex flex-wrap align-items-center justify-content-between p-3 mb-4" style="background: var(--surface); border: 1px solid var(--border); border-radius: 12px; gap: 12px;">
        <div class="d-flex align-items-center" style="gap: 12px;">
          @if($message->photo)
            <img src="{{ $message->photo }}" alt="{{ $message->name }}" class="rounded-circle" style="width: 44px; height: 44px; object-fit: cover; border: 1px solid var(--border);">
          @else
            <span class="avatar-initials" style="width: 44px; height: 44px; font-size: 15px;">{{ strtoupper(substr($message->name ?? 'C', 0, 1)) }}</span>
          @endif
          <div>
            <div class="font-weight-bold">{{ $message->name }}</div>
            <div class="small text-muted">
              <a href="mailto:{{ $message->email }}" style="color: var(--brand);">{{ $message->email }}</a>
              @if($message->phone)
                <span>&bull; {{ $message->phone }}</span>
              @endif
            </div>
          </div>
        </div>
        <div class="small text-muted">
          Received {{ $message->created_at ? $message->created_at->format('M d, Y \a\t h:i A') : '' }}
        </div>
      </div>

      <h5 class="font-weight-bold mb-3" style="letter-spacing: -0.015em;">{{ $message->subject }}</h5>
      <div class="p-4" style="background: var(--bg); border: 1px solid var(--border); border-radius: 12px; white-space: pre-line; line-height: 1.65; color: var(--ink);">{{ trim($message->message) }}</div>
    @endif
  </div>
</div>
@endsection
