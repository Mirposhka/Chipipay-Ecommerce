@extends('user.layouts.master')
@section('title', config('app.name') . ' | My Comments')

@section('account-content')
    <div class="account-card">
        <div class="account-card-header">
            <h5>My Blog Comments</h5>
        </div>
        @if($comments->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover account-table mb-0">
                    <thead>
                        <tr>
                            <th>Article</th>
                            <th>Comment</th>
                            <th>Date</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($comments as $comment)
                            <tr>
                                <td class="font-weight-bold">
                                    @if(optional($comment->post)->slug)
                                        <a href="{{ route('blog.detail', $comment->post->slug) }}">{{ $comment->post->title }}</a>
                                    @else
                                        {{ optional($comment->post)->title ?? 'Deleted article' }}
                                    @endif
                                </td>
                                <td>{{ $comment->comment }}</td>
                                <td class="small text-muted">{{ $comment->created_at->format('M d, Y') }}</td>
                                <td class="text-right" style="white-space: nowrap;">
                                    <a href="{{ route('user.post-comment.edit', $comment->id) }}" class="btn btn-outline-neutral btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('user.post-comment.delete', [$comment->id]) }}" class="d-inline" onsubmit="return confirm('Delete this comment?');">
                                        @csrf
                                        @method('delete')
                                        <button class="btn btn-danger-soft btn-sm ml-1" type="submit" aria-label="Delete comment"><i class="fa fa-trash-o"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($comments->hasPages())
                <div class="p-3 d-flex justify-content-end">{{ $comments->links() }}</div>
            @endif
        @else
            <div class="account-card-body text-center py-5">
                <h6 class="font-weight-bold mb-1">No comments yet</h6>
                <p class="text-muted small mb-0">Comments you post on blog articles will appear here.</p>
            </div>
        @endif
    </div>
@endsection
