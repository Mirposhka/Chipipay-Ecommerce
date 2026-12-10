@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Blog')

@section('main-content')
    <!-- Breadcrumbs -->
    <div class="breadcrumbs">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="bread-inner">
                        <ul class="bread-list">
                            <li><a href="{{route('home')}}">Home<i class="ti-arrow-right"></i></a></li>
                            <li class="active"><a href="javascript:void(0);">Blog</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Breadcrumbs -->

    <!-- Start Blog -->
    <section class="blog-single shop-blog grid section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-12">
                    <div class="row">
                        @forelse($posts as $post)
                            <div class="col-lg-6 col-md-6 col-12">
                                <div class="shop-single-blog">
                                    <img src="{{$post->photo}}" alt="{{$post->title}}">
                                    <div class="content">
                                        <p class="date">
                                            <i class="fa fa-calendar" aria-hidden="true"></i> {{$post->created_at->format('d M, Y')}}
                                            <span class="float-right">
                                                <i class="fa fa-user" aria-hidden="true"></i> {{optional($post->author_info)->name ?? 'Editorial'}}
                                            </span>
                                        </p>
                                        <a href="{{route('blog.detail', $post->slug)}}" class="title">{{$post->title}}</a>
                                        <p>{!! html_entity_decode($post->summary) !!}</p>
                                        <a href="{{route('blog.detail', $post->slug)}}" class="more-btn">Read Article</a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <h4 class="mb-2">No articles found</h4>
                                <p class="text-muted mb-3">Try a different search term or browse all posts.</p>
                                <a href="{{route('blog')}}" class="btn">View All Posts</a>
                            </div>
                        @endforelse

                        @if($posts instanceof \Illuminate\Pagination\LengthAwarePaginator)
                        <div class="col-12 d-flex justify-content-center mt-3">
                            {{$posts->appends(request()->query())->links()}}
                        </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="main-sidebar">
                        <div class="single-widget search">
                            <form class="form" method="GET" action="{{route('blog.search')}}">
                                <input type="text" placeholder="Search articles..." name="search" value="{{ request('search') }}">
                                <button class="button" type="submit" aria-label="Search blog"><i class="fa fa-search"></i></button>
                            </form>
                        </div>
                        <div class="single-widget category">
                            <h3 class="title">Categories</h3>
                            <ul class="categor-list">
                                @foreach(Helper::postCategoryList('all') as $cat)
                                    <li><a href="{{route('blog.category', $cat->slug)}}">{{$cat->title}}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="single-widget recent-post">
                            <h3 class="title">Recent Posts</h3>
                            @foreach($recent_posts as $rpost)
                                <div class="single-post">
                                    <div class="image">
                                        <img src="{{$rpost->photo}}" alt="{{$rpost->title}}">
                                    </div>
                                    <div class="content">
                                        <h5><a href="{{route('blog.detail', $rpost->slug)}}">{{$rpost->title}}</a></h5>
                                        <ul class="comment">
                                            <li><i class="fa fa-calendar" aria-hidden="true"></i> {{$rpost->created_at->format('d M, Y')}}</li>
                                            <li><i class="fa fa-user" aria-hidden="true"></i> {{optional($rpost->author_info)->name ?? 'Editorial'}}</li>
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="single-widget side-tags">
                            <h3 class="title">Tags</h3>
                            <ul class="tag">
                                @foreach(Helper::postTagList('all') as $tag)
                                    <li><a href="{{route('blog.tag', $tag->title)}}">{{$tag->title}}</a></li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="single-widget newsletter">
                            <h3 class="title">Newsletter</h3>
                            <div class="letter-inner">
                                <h4>Get new articles &amp; store updates.</h4>
                                <form method="POST" action="{{route('subscribe')}}" class="form-inner">
                                    @csrf
                                    <input type="email" name="email" placeholder="Enter your email" required>
                                    <button type="submit" class="btn w-100 mt-2">Subscribe</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--/ End Blog -->
@endsection
@push('styles')
    <style>
        .pagination { display: inline-flex; }
    </style>
@endpush
