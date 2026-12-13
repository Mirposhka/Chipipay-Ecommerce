@extends('frontend.layouts.master')

@section('title', $post->title . ' | ' . config('app.name'))

@section('main-content')
    <div class="breadcrumbs">
        <div class="container">
            <div class="bread-inner">
                <ul class="bread-list">
                    <li><a href="{{ route('home') }}">Home<i class="ti-arrow-right"></i></a></li>
                    <li><a href="{{ route('blog') }}">Blog<i class="ti-arrow-right"></i></a></li>
                    <li class="active">{{ $post->title }}</li>
                </ul>
            </div>
        </div>
    </div>

    <section class="blog-single section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12">
                    <div class="blog-single-main">
                        <div class="row">
                            <div class="col-12">
                                <div class="image">
                                    <img src="{{ $post->photo }}" alt="{{ $post->title }}">
                                </div>
                                <div class="blog-detail">
                                    <h2 class="blog-title">{{ $post->title }}</h2>
                                    <div class="blog-meta">
                                        <span class="author">
                                            <a href="javascript:void(0);"><i class="fa fa-user"></i>By {{ optional($post->author_info)->name ?? 'Editorial' }}</a>
                                            <a href="javascript:void(0);"><i class="fa fa-calendar"></i>{{ $post->created_at->format('M d, Y') }}</a>
                                            <a href="#comments"><i class="fa fa-comments"></i>Comments ({{ $post->allComments->count() }})</a>
                                        </span>
                                    </div>
                                    <div class="content">
                                        @if($post->quote)
                                            <blockquote><i class="fa fa-quote-left"></i> {!! $post->quote !!}</blockquote>
                                        @endif
                                        <p>{!! $post->description !!}</p>
                                    </div>
                                </div>
                                @php $postTags = array_filter(array_map('trim', explode(',', (string) $post->tags))); @endphp
                                @if(!empty($postTags))
                                    <div class="share-social">
                                        <div class="content-tags">
                                            <h4>Tags:</h4>
                                            <ul class="tag-inner">
                                                @foreach($postTags as $tag)
                                                    <li><a href="{{ route('blog.tag', $tag) }}">{{ $tag }}</a></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="col-12 mt-4">
                                @auth
                                    <div class="reply">
                                        <div class="reply-head comment-form" id="commentFormContainer">
                                            <h2 class="reply-title">Leave a Comment</h2>
                                            <form class="form comment_form" id="commentForm" action="{{ route('post-comment.store', $post->slug) }}" method="POST">
                                                @csrf
                                                <div class="form-group comment_form_body">
                                                    <label for="comment">Your Message<span>*</span></label>
                                                    <textarea name="comment" id="comment" rows="5" placeholder="Write a comment..." required></textarea>
                                                    <input type="hidden" name="parent_id" id="parent_id" value="">
                                                    @error('comment')<span class="text-danger small">{{ $message }}</span>@enderror
                                                </div>
                                                <div class="form-group button">
                                                    <button type="submit" class="btn btn-brand">
                                                        <span class="comment_btn comment">Post Comment</span>
                                                        <span class="comment_btn reply" style="display: none;">Reply Comment</span>
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                @else
                                    <div class="guest-prompt-box">
                                        <p class="mb-2">Sign in to join the conversation.</p>
                                        <a href="{{ route('login.form') }}" class="btn btn-brand btn-sm mr-2">Sign In</a>
                                        <a href="{{ route('register.form') }}" class="btn btn-outline-neutral btn-sm">Create Account</a>
                                    </div>
                                @endauth
                            </div>

                            <div class="col-12" id="comments">
                                <div class="comments">
                                    <h3 class="comment-title">Comments ({{ $post->allComments->count() }})</h3>
                                    @include('frontend.pages.comment', ['comments' => $post->comments, 'post_id' => $post->id, 'depth' => 3])
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-12">
                    <div class="main-sidebar">
                        <div class="single-widget search">
                            <form class="form" method="GET" action="{{ route('blog.search') }}">
                                <input type="text" placeholder="Search articles..." name="search">
                                <button class="button" type="submit" aria-label="Search blog"><i class="fa fa-search"></i></button>
                            </form>
                        </div>
                        <div class="single-widget category">
                            <h3 class="title">Categories</h3>
                            <ul class="categor-list">
                                @foreach(Helper::postCategoryList('all') as $cat)
                                    <li><a href="{{ route('blog.category', $cat->slug) }}">{{ $cat->title }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="single-widget recent-post">
                            <h3 class="title">Recent Posts</h3>
                            @foreach($recent_posts as $rpost)
                                <div class="single-post">
                                    <div class="image">
                                        <img src="{{ $rpost->photo }}" alt="{{ $rpost->title }}">
                                    </div>
                                    <div class="content">
                                        <h5><a href="{{ route('blog.detail', $rpost->slug) }}">{{ $rpost->title }}</a></h5>
                                        <ul class="comment">
                                            <li><i class="fa fa-calendar" aria-hidden="true"></i> {{ $rpost->created_at->format('d M, Y') }}</li>
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="single-widget side-tags">
                            <h3 class="title">Tags</h3>
                            <ul class="tag">
                                @foreach(Helper::postTagList('all') as $tag)
                                    <li><a href="{{ route('blog.tag', $tag->title) }}">{{ $tag->title }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
<script>
$(function() {
    $('.btn-reply.reply').on('click', function(e) {
        e.preventDefault();
        $('.btn-reply.reply').show();
        $('.comment_btn.comment').hide();
        $('.comment_btn.reply').show();
        $(this).hide();
        $('.btn-reply.cancel').hide();
        $(this).siblings('.btn-reply.cancel').show();

        var parentId = $(this).data('id');
        var $form = $('#commentForm');
        $form.find('#parent_id').val(parentId);
        $('#commentFormContainer').hide();
        $(this).parents('.comment-list').append($form).fadeIn('fast');
    });

    $('.comment-list').on('click', '.btn-reply.cancel', function(e) {
        e.preventDefault();
        $(this).hide();
        $('.btn-reply.reply').show();
        $('.comment_btn.reply').hide();
        $('.comment_btn.comment').show();

        var $form = $('#commentForm');
        $form.find('#parent_id').val('');
        $('#commentFormContainer').show().append($form);
    });
});
</script>
@endpush
