@extends('user.layouts.master')
@section('title', config('app.name') . ' | Edit Comment')

@section('account-content')
    <div class="account-card">
        <div class="account-card-header">
            <h5>Edit Comment</h5>
            <a href="{{ route('user.post-comment.index') }}" class="btn btn-outline-neutral btn-sm">&larr; My Comments</a>
        </div>
        <div class="account-card-body">
            <form action="{{ route('user.post-comment.update', $comment->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="form-group">
                    <label class="font-weight-bold small">Article</label>
                    <input type="text" disabled class="form-control" value="{{ optional($comment->post)->title ?? 'Article' }}">
                </div>
                <div class="form-group">
                    <label for="comment" class="font-weight-bold small">Your Comment</label>
                    <textarea name="comment" id="comment" rows="5" class="form-control" required>{{ old('comment', $comment->comment) }}</textarea>
                    @error('comment')<span class="text-danger small">{{ $message }}</span>@enderror
                </div>
                <div class="d-flex justify-content-end" style="gap: 8px;">
                    <a href="{{ route('user.post-comment.index') }}" class="btn btn-outline-neutral">Cancel</a>
                    <button type="submit" class="btn btn-brand">Save Comment</button>
                </div>
            </form>
        </div>
    </div>
@endsection
