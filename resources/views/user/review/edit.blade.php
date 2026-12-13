@extends('user.layouts.master')
@section('title', config('app.name') . ' | Edit Review')

@section('account-content')
    <div class="account-card">
        <div class="account-card-header">
            <h5>Edit Product Review</h5>
            <a href="{{ route('user.productreview.index') }}" class="btn btn-outline-neutral btn-sm">&larr; My Reviews</a>
        </div>
        <div class="account-card-body">
            <form action="{{ route('user.productreview.update', $review->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label class="font-weight-bold small">Product</label>
                    <input type="text" disabled class="form-control" value="{{ optional($review->product)->title ?? 'Product' }}">
                </div>
                <div class="form-group">
                    <label for="rate" class="font-weight-bold small">Star Rating</label>
                    <select name="rate" id="rate" class="form-control no-nice-select" required>
                        @for($r = 5; $r >= 1; $r--)
                            <option value="{{ $r }}" {{ (int) old('rate', $review->rate) === $r ? 'selected' : '' }}>{{ $r }} {{ \Illuminate\Support\Str::plural('Star', $r) }}</option>
                        @endfor
                    </select>
                    @error('rate')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label for="review" class="font-weight-bold small">Your Review</label>
                    <textarea name="review" id="review" rows="5" class="form-control" required>{{ old('review', $review->review) }}</textarea>
                    @error('review')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>
                <div class="d-flex justify-content-end" style="gap: 8px;">
                    <a href="{{ route('user.productreview.index') }}" class="btn btn-outline-neutral">Cancel</a>
                    <button type="submit" class="btn btn-brand">Save Review</button>
                </div>
            </form>
        </div>
    </div>
@endsection
