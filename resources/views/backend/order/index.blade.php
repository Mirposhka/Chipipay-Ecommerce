@extends('backend.layouts.master')

@section('main-content')
 <!-- DataTales Example -->
 <div class="card shadow mb-4">
     <div class="row">
         <div class="col-md-12">
            @include('backend.layouts.notification')
         </div>
     </div>
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold">Customer Orders</h6>
      <span class="small text-muted">{{ $orders->total() }} total</span>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        @if(count($orders)>0)
        <table class="table table-bordered table-hover" id="order-dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>#</th>
              <th>Order No.</th>
              <th>Customer</th>
              <th>Payment</th>
              <th>Qty.</th>
              <th>Shipping</th>
              <th>Total</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach($orders as $order)
                <tr>
                    <td>{{$order->id}}</td>
                    <td class="font-weight-bold">{{$order->order_number}}</td>
                    <td>
                      <div class="font-weight-bold">{{$order->first_name}} {{$order->last_name}}</div>
                      <div class="small text-muted">{{$order->email}}</div>
                    </td>
                    <td>
                      <span class="text-uppercase small font-weight-bold">{{$order->payment_method}}</span>
                      @if(strtolower($order->payment_status) === 'paid')
                        <span class="badge badge-success ml-1">Paid</span>
                      @else
                        <span class="badge badge-warning ml-1">Unpaid</span>
                      @endif
                    </td>
                    <td>{{$order->quantity}}</td>
                    <td>₱{{number_format((float) optional($order->shipping)->price, 2)}}</td>
                    <td class="font-weight-bold">₱{{number_format($order->total_amount, 2)}}</td>
                    <td>
                        @if($order->status=='new')
                          <span class="badge badge-primary">New</span>
                        @elseif($order->status=='process')
                          <span class="badge badge-warning">Processing</span>
                        @elseif($order->status=='delivered')
                          <span class="badge badge-success">Delivered</span>
                        @else
                          <span class="badge badge-danger">Cancelled</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{route('order.show',$order->id)}}" class="btn btn-warning btn-sm mr-1" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" title="View details" data-placement="bottom"><i class="fas fa-eye"></i></a>
                        <a href="{{route('order.edit',$order->id)}}" class="btn btn-primary btn-sm mr-1" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" title="Update status" data-placement="bottom"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{route('order.destroy',[$order->id])}}">
                          @csrf 
                          @method('delete')
                          <button class="btn btn-danger btn-sm dltBtn" data-id="{{$order->id}}" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>  
            @endforeach
          </tbody>
        </table>
        <div class="mt-3 d-flex justify-content-end">{{$orders->links()}}</div>
        @else
          <div class="text-center py-5">
            <h6 class="font-weight-bold mb-1">No orders yet</h6>
            <p class="text-muted small mb-0">Customer orders placed at checkout will appear here.</p>
          </div>
        @endif
      </div>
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
  </style>
@endpush

@push('scripts')

  <!-- Page level plugins -->
  <script src="{{asset('backend/vendor/datatables/jquery.dataTables.min.js')}}"></script>
  <script src="{{asset('backend/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/2.1.2/sweetalert.min.js"></script>

  <!-- Page level custom scripts -->
  <script src="{{asset('backend/js/demo/datatables-demo.js')}}"></script>
  <script>
      
      $('#order-dataTable').DataTable( {
            "columnDefs":[
                {
                    "orderable":false,
                    "targets":[8]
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