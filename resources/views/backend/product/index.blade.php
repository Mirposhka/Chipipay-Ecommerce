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
      <h6 class="m-0 font-weight-bold">Products Catalog</h6>
      <a href="{{route('product.create')}}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Add Product</a>
    </div>
    <div class="card-body">
      <div class="table-responsive">
        @if(count($products)>0)
        <table class="table table-bordered table-hover" id="product-dataTable" width="100%" cellspacing="0">
          <thead>
            <tr>
              <th>#</th>
              <th>Title</th>
              <th>Category</th>
              <th>Featured</th>
              <th>Price</th>
              <th>Discount</th>
              <th>Size</th>
              <th>Condition</th>
              <th>Brand</th>
              <th>Stock</th>
              <th>Photo</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>

            @foreach($products as $product)
                <tr>
                    <td>{{$product->id}}</td>
                    <td class="font-weight-bold">{{$product->title}}</td>
                    <td>{{ optional($product->cat_info)->title ?? '—' }}
                      @if(optional($product->sub_cat_info)->title)
                        <div class="small text-muted">{{ $product->sub_cat_info->title }}</div>
                      @endif
                    </td>
                    <td>{{(($product->is_featured==1)? 'Yes': 'No')}}</td>
                    <td class="font-weight-bold">₱{{number_format($product->price, 2)}}</td>
                    <td>{{$product->discount}}%</td>
                    <td>{{$product->size}}</td>
                    <td><span class="text-capitalize">{{$product->condition}}</span></td>
                    <td>{{ ucfirst(optional($product->brand)->title ?? '—') }}</td>
                    <td>
                      @if($product->stock > 5)
                        <span class="badge badge-success">{{$product->stock}}</span>
                      @elseif($product->stock > 0)
                        <span class="badge badge-warning">{{$product->stock}} low</span>
                      @else
                        <span class="badge badge-danger">Out</span>
                      @endif
                    </td>
                    <td>
                        @if($product->photo)
                            @php $photo = explode(',', $product->photo); @endphp
                            <img src="{{$photo[0]}}" class="img-fluid zoom" style="width:48px; height:48px; object-fit:cover; border-radius:8px; border:1px solid var(--border);" alt="{{$product->title}}">
                        @else
                            <img src="{{asset('backend/img/thumbnail-default.jpg')}}" class="img-fluid" style="width:48px; height:48px; object-fit:cover; border-radius:8px;" alt="{{$product->title}}">
                        @endif
                    </td>
                    <td>
                        @if($product->status=='active')
                            <span class="badge badge-success">Active</span>
                        @else
                            <span class="badge badge-warning">Inactive</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{route('product.edit',$product->id)}}" class="btn btn-primary btn-sm mr-1" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" title="Edit" data-placement="bottom"><i class="fas fa-edit"></i></a>
                        <form method="POST" action="{{route('product.destroy',[$product->id])}}">
                          @csrf
                          @method('delete')
                          <button class="btn btn-danger btn-sm dltBtn" data-id="{{$product->id}}" style="height:30px; width:30px;border-radius:50%" data-toggle="tooltip" data-placement="bottom" title="Delete"><i class="fas fa-trash-alt"></i></button>
                        </form>
                    </td>
                </tr>
            @endforeach
          </tbody>
        </table>
        <span style="float:right">{{$products->links()}}</span>
        @else
          <div class="text-center py-5">
            <h6 class="font-weight-bold mb-1">No products in catalog</h6>
            <p class="text-muted small mb-3">Add your first product with pricing, photos, and stock levels.</p>
            <a href="{{route('product.create')}}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i> Add Product</a>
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
      .zoom {
        transition: transform .2s ease;
      }
      .zoom:hover {
        transform: scale(1.8);
        position: relative;
        z-index: 10;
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

      $('#product-dataTable').DataTable( {
        "scrollX": false,
            "columnDefs":[
                {
                    "orderable":false,
                    "targets":[10,11,12]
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
