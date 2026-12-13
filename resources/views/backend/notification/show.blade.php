@php $unreadNotifications = Auth::user()->unreadNotifications; $notifCount = $unreadNotifications->count(); @endphp
<div id="notifications">
    <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" aria-label="Notifications">
        <i class="fas fa-bell fa-fw"></i>
        @if($notifCount > 0)
            <span class="badge badge-danger badge-counter">
                @if($notifCount > 5)
                    <span data-count="5" class="count">5+</span>
                @else
                    <span class="count" data-count="{{$notifCount}}">{{$notifCount}}</span>
                @endif
            </span>
        @endif
    </a>
    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="alertsDropdown">
        <h6 class="dropdown-header">Notifications Center</h6>
        @forelse($unreadNotifications->take(5) as $notification)
            <a class="dropdown-item d-flex align-items-center" href="{{route('admin.notification',$notification->id)}}">
                <div class="mr-3">
                    <div class="icon-circle" style="background: var(--brand);">
                        <i class="fas {{$notification->data['fas'] ?? 'fa-bell'}} text-white"></i>
                    </div>
                </div>
                <div>
                    <div class="small text-gray-500">{{$notification->created_at->format('M d, Y g:i A')}}</div>
                    <span class="font-weight-bold">{{$notification->data['title'] ?? 'Notification'}}</span>
                </div>
            </a>
        @empty
            <div class="px-3 py-4 text-center small text-muted">You're all caught up—no unread alerts.</div>
        @endforelse
        <a class="dropdown-item text-center small font-weight-bold" style="color: var(--brand);" href="{{route('all.notification')}}">View All Notifications</a>
    </div>
</div>