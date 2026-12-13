@extends('backend.layouts.master')
@section('title', config('app.name') . ' | Notifications')
@section('main-content')
<div class="card">
    <div class="row">
        <div class="col-md-12">
           @include('backend.layouts.notification')
        </div>
    </div>
  <div class="card-header d-flex align-items-center justify-content-between">
    <h6 class="m-0">System Notifications</h6>
    <span class="small text-muted">{{ count(Auth::user()->Notifications) }} total</span>
  </div>
  <div class="card-body">
    @if(count(Auth::user()->Notifications)>0)
    <div class="table-responsive">
      <table class="table table-hover admin-table" id="notification-dataTable">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Received</th>
            <th scope="col">Event</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach ( Auth::user()->Notifications as $notification)
          <tr>
            <td scope="row">{{$loop->index +1}}</td>
            <td class="small text-muted">{{$notification->created_at->format('M d, Y · h:i A')}}</td>
            <td class="{{ $notification->unread() ? 'font-weight-bold' : '' }}">
              {{$notification->data['title'] ?? 'Notification'}}
              @if($notification->unread())
                <span class="badge badge-primary ml-1">New</span>
              @endif
            </td>
            <td>
              <a href="{{route('admin.notification', $notification->id) }}" class="btn btn-primary btn-sm mr-1" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" title="Open" data-placement="bottom"><i class="fas fa-eye"></i></a>
              <form method="POST" action="{{ route('notification.delete', $notification->id) }}">
                @csrf
                @method('delete')
                <button class="btn btn-danger btn-sm dltBtn" data-id="{{$notification->id}}" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt"></i></button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    @else
      <div class="text-center py-5">
        <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center" style="width: 46px; height: 46px; border-radius: 13px; background: var(--surface); border: 1px solid var(--border); color: var(--muted);">
          <i class="fas fa-bell"></i>
        </div>
        <h6 class="font-weight-bold mb-1">All caught up</h6>
        <p class="text-muted small mb-0">Order alerts and store activity notifications will appear here.</p>
      </div>
    @endif
  </div>
</div>
@endsection
@push('styles')
  <link href="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />

@endpush
@push('scripts')
  <script src="{{asset('backend/vendor/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="{{asset('backend/js/demo/datatables-demo.js')}}"></script>
  <script>

      $('#notification-dataTable').DataTable( {
            "columnDefs":[
                {
                    "orderable":false,
                    "targets":[3]
                }
            ]
        } );

        // Sweet alert

        function deleteData(id){

        }
  </script>
  <script>
    $(document).ready(function(){
      $.ajaxSetup({
          headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
          }
      });
        $('.dltBtn').click(function(e){
          var form=$(this).closest('form');
            var dataID=$(this).data('id');
            // alert(dataID);
            e.preventDefault();
            swal({
                  title: "Are you sure?",
                  text: "Once deleted, you will not be able to recover this data!",
                  icon: "warning",
                  buttons: true,
                  dangerMode: true,
              })
              .then((willDelete) => {
                  if (willDelete) {
                    form.submit();
                  } else {
                      swal("Your data is safe!");
                  }
              });
        })
    })
  </script>
@endpush
