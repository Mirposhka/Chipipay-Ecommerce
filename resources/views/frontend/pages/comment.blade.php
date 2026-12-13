@foreach($comments as $comment)
@php
    $dep = $depth - 1;
    $authorName = optional($comment->user_info)->name ?? 'Reader';
    $authorPhoto = optional($comment->user_info)->photo ?: asset('backend/img/avatar.png');
@endphp
<div class="display-comment" @if($comment->parent_id != null) style="margin-left:40px;" @endif>
    <div class="comment-list">
        <div class="single-comment">
            <img src="{{ $authorPhoto }}" alt="{{ $authorName }}">
            <div class="content">
                <h4>{{ $authorName }} <span>At {{ $comment->created_at->format('g:i A') }} on {{ $comment->created_at->format('M d, Y') }}</span></h4>
                <p>{{ $comment->comment }}</p>
                @if($dep)
                    <div class="button">
                        <a href="#" class="btn btn-reply reply" data-id="{{ $comment->id }}"><i class="fa fa-reply" aria-hidden="true"></i>Reply</a>
                        <a href="#" class="btn btn-reply cancel" style="display: none;"><i class="fa fa-times" aria-hidden="true"></i>Cancel</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
    @include('frontend.pages.comment', ['comments' => $comment->replies, 'depth' => $dep])
</div>
@endforeach
