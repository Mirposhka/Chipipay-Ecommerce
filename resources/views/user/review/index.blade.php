@extends('user.layouts.master')
@section('title', config('app.name') . ' | My Reviews')

@section('account-content')
    <div class="account-card">
        <div class="account-card-header">
            <h5>My Product Reviews</h5>
        </div>
        @if($reviews->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover account-table mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Rating</th>
                            <th>Review</th>
                            <th>Date</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($reviews as $review)
                            <tr>
                                <td class="font-weight-bold">
                                    @if(optional($review->product)->slug)
                                        <a href="{{ route('product-detail', $review->product->slug) }}">{{ $review->product->title }}</a>
                                    @else
                                        {{ optional($review->product)->title ?? 'Deleted product' }}
                                    @endif
                                </td>
                                <td style="color: #D97706; white-space: nowrap;">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa {{ $review->rate >= $i ? 'fa-star' : 'fa-star-o' }}"></i>
                                    @endfor
                                </td>
                                <td>{{ $review->review }}</td>
                                <td class="small text-muted">{{ $review->created_at->format('M d, Y') }}</td>
                                <td class="text-right" style="white-space: nowrap;">
                                    <a href="{{ route('user.productreview.edit', $review->id) }}" class="btn btn-outline-neutral btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('user.productreview.delete', [$review->id]) }}" class="d-inline" onsubmit="return confirm('Delete this review?');">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-danger-soft btn-sm ml-1" type="submit" aria-label="Delete review"><i class="fa fa-trash-o"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($reviews->hasPages())
                <div class="p-3 d-flex justify-content-end">{{ $reviews->links() }}</div>
            @endif
        @else
            <div class="account-card-body text-center py-5">
                <h6 class="font-weight-bold mb-1">No product reviews yet</h6>
                <p class="text-muted small mb-0">Reviews you submit on product pages will appear here.</p>
            </div>
        @endif
    </div>
@endsection
