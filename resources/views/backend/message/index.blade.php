@extends('backend.layouts.master')
@section('main-content')
<div class="card">
  <div class="row">
    <div class="col-md-12">
       @include('backend.layouts.notification')
    </div>
  </div>
  <div class="card-header d-flex align-items-center justify-content-between">
    <h6 class="m-0">Customer Inquiries</h6>
    <span class="small text-muted">{{ $messages->total() }} total</span>
  </div>
  <div class="card-body">
    @if(count($messages)>0)
    <div class="table-responsive">
      <table class="table table-hover message-table" id="message-dataTable">
        <thead>
          <tr>
            <th scope="col">#</th>
            <th scope="col">Sender</th>
            <th scope="col">Subject</th>
            <th scope="col">Received</th>
            <th scope="col">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach ( $messages as $message)
          <tr>
            <td scope="row">{{$loop->index +1}}</td>
            <td>
              <div class="font-weight-bold">
                {{$message->name}}
                @if(!$message->read_at)
                  <span class="badge badge-primary ml-1">Unread</span>
                @endif
              </div>
              <div class="small text-muted">{{$message->email}}</div>
            </td>
            <td class="{{ !$message->read_at ? 'font-weight-bold' : '' }}">{{$message->subject}}</td>
            <td class="small text-muted">{{$message->created_at->format('M d, Y · h:i A')}}</td>
            <td>
              <a href="{{route('message.show',$message->id)}}" class="btn btn-primary btn-sm mr-1" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" title="Read inquiry" data-placement="bottom"><i class="fas fa-eye"></i></a>
              <form method="POST" action="{{route('message.destroy',[$message->id])}}">
                @csrf 
                @method('delete')
                <button class="btn btn-danger btn-sm dltBtn" data-id="{{$message->id}}" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt"></i></button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <nav class="blog-pagination justify-content-end d-flex mt-3">
      {{$messages->links()}}
    </nav>
    @else
      <div class="text-center py-5">
        <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center" style="width: 46px; height: 46px; border-radius: 13px; background: var(--surface); border: 1px solid var(--border); color: var(--muted);">
          <i class="fas fa-inbox"></i>
        </div>
        <h6 class="font-weight-bold mb-1">No customer inquiries yet</h6>
        <p class="text-muted small mb-0">Messages submitted through the storefront Contact page will appear here.</p>
      </div>
    @endif
  </div>
</div>
@endsection
@push('styles')
  <link href="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.min.css" />
  <style>
      div.dataTables_wrapper div.dataTables_paginate{
          display: none;
      }
      .zoom {
        transition: transform .2s; /* Animation */
      }

      .zoom:hover {
        transform: scale(3.2);
      }
  </style>
@endpush
@push('scripts')
  <script src="{{asset('backend/vendor/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="{{asset('backend/js/demo/datatables-demo.js')}}"></script>
  <script>
      
      $('#message-dataTable').DataTable( {
            "columnDefs":[
                {
                    "orderable":false,
                    "targets":[4]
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