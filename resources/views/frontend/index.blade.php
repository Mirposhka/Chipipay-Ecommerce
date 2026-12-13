@extends('frontend.layouts.master')
@section('title', config('app.name') . ' | Everyday Store')
@section('main-content')

@if(count($banners) > 0)
    <section id="Gslider" class="carousel slide hero-carousel" data-ride="carousel">
        @if(count($banners) > 1)
            <ol class="carousel-indicators">
                @foreach($banners as $key => $banner)
                    <li data-target="#Gslider" data-slide-to="{{ $key }}" class="{{ $key == 0 ? 'active' : '' }}"></li>
                @endforeach
            </ol>
        @endif
        <div class="carousel-inner" role="listbox">
            @foreach($banners as $key => $banner)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <img class="first-slide" src="{{ $banner->photo }}" alt="{{ $banner->title }}">
                    <div class="carousel-caption text-left">
                        <span class="hero-eyebrow">Featured Collection</span>
                        <h1>{{ $banner->title }}</h1>
                        <p>{!! \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($banner->description)), 160) !!}</p>
                        <div class="hero-actions">
                            <a class="btn btn-brand" href="{{ route('product-grids') }}">Shop Now <i class="fa fa-arrow-right ml-2"></i></a>
                            <a class="btn hero-btn-ghost" href="#new-arrivals">New Arrivals</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if(count($banners) > 1)
            <a class="carousel-control-prev" href="#Gslider" role="button" data-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="sr-only">Previous</span>
            </a>
            <a class="carousel-control-next" href="#Gslider" role="button" data-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="sr-only">Next</span>
            </a>
        @endif
    </section>
@else
    @php
        $heroFeature = ($featured && $featured->isNotEmpty()) ? $featured->first() : $product_lists->first();
        $heroPhoto = $heroFeature ? explode(',', $heroFeature->photo)[0] : null;
        $heroPrice = $heroFeature ? round((float) $heroFeature->price * (1 - ((float) ($heroFeature->discount ?? 0)) / 100), 2) : null;
    @endphp
    <section class="store-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-12 mb-4 mb-lg-0">
                    <span class="section-eyebrow">Welcome to {{ config('app.name') }}</span>
                    <h1 class="store-hero-title">
                        Quality essentials for <em class="font-serif-editorial">everyday</em> living.
                    </h1>
                    <p class="store-hero-lead">
                        Shop curated apparel, home, and daily carry items with live inventory, fast PayPal or Cash on Delivery checkout, and order tracking.
                    </p>
                    <div class="hero-actions">
                        <a href="{{ route('product-grids') }}" class="btn btn-brand">Shop All Products <i class="fa fa-arrow-right ml-2"></i></a>
                        <a href="#new-arrivals" class="btn btn-outline-neutral">New Arrivals</a>
                    </div>
                </div>
                @if($heroFeature)
                    <div class="col-lg-6 col-12">
                        <a href="{{ route('product-detail', $heroFeature->slug) }}" class="hero-feature-card">
                            <div class="hero-feature-img">
                                @if($heroPhoto)
                                    <img src="{{ $heroPhoto }}" alt="{{ $heroFeature->title }}">
                                @endif
                            </div>
                            <div class="hero-feature-body">
                                <div>
                                    <span class="section-eyebrow mb-1">{{ optional($heroFeature->cat_info)->title ?? 'Featured Pick' }}</span>
                                    <h3 class="h5 font-weight-bold mb-1" style="color: var(--ink);">{{ $heroFeature->title }}</h3>
                                    @if($heroPrice !== null)
                                        <span class="font-weight-bold" style="color: var(--brand);">₱{{ number_format($heroPrice, 2) }}</span>
                                    @endif
                                </div>
                                <span class="btn btn-brand btn-sm">View &rarr;</span>
                            </div>
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endif

<section class="guarantees-band">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-sm-6 col-12 mb-3 mb-lg-0">
                <div class="guarantee-item">
                    <i class="ti-truck"></i>
                    <div>
                        <h4>Free Shipping Over ₱1,500</h4>
                        <p>Flat-rate delivery nationwide</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-12 mb-3 mb-lg-0">
                <div class="guarantee-item">
                    <i class="ti-reload"></i>
                    <div>
                        <h4>30-Day Returns</h4>
                        <p>Simple exchanges &amp; support</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-12 mb-3 mb-sm-0">
                <div class="guarantee-item">
                    <i class="ti-shield"></i>
                    <div>
                        <h4>PayPal &amp; COD</h4>
                        <p>Secure online or cash payment</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-12">
                <div class="guarantee-item">
                    <i class="ti-check-box"></i>
                    <div>
                        <h4>Live Inventory</h4>
                        <p>Stock reserved at checkout</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@php $topCategories = $category_lists->take(3); @endphp
@if($topCategories->isNotEmpty())
<section class="modern-section">
    <div class="container">
        <div class="section-header-row">
            <div>
                <span class="section-eyebrow">Departments</span>
                <h2>Shop by Category</h2>
            </div>
            <a href="{{ route('product-grids') }}" class="section-link">All products <i class="fa fa-arrow-right ml-1"></i></a>
        </div>
        <div class="row">
            @foreach($topCategories as $cat)
                <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                    <a href="{{ route('product-cat', $cat->slug) }}" class="category-card">
                        @if($cat->photo)
                            <img src="{{ $cat->photo }}" alt="{{ $cat->title }}">
                        @else
                            <div class="category-card-placeholder"></div>
                        @endif
                        <div class="category-card-overlay">
                            <h3>{{ $cat->title }}</h3>
                            <span>Browse department <i class="fa fa-arrow-right ml-1"></i></span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<section id="new-arrivals" class="product-area modern-section modern-section-surface">
    <div class="container">
        <div class="section-header-row">
            <div>
                <span class="section-eyebrow">Catalog</span>
                <h2>New Arrivals</h2>
            </div>
            <a href="{{ route('product-grids') }}" class="section-link">View all products <i class="fa fa-arrow-right ml-1"></i></a>
        </div>

        @if($category_lists->isNotEmpty() && $product_lists->isNotEmpty())
            <div class="filter-bar filter-tope-group" role="tablist" aria-label="Filter products by category">
                <button type="button" class="filter-pill how-active1" data-filter="*">All</button>
                @foreach($category_lists as $cat)
                    <button type="button" class="filter-pill" data-filter=".cat-{{ $cat->id }}">{{ $cat->title }}</button>
                @endforeach
            </div>
        @endif

        @if($product_lists->isNotEmpty())
            <div class="row isotope-grid" id="myTabContent">
                @foreach($product_lists as $product)
                    <div class="col-sm-6 col-md-4 col-lg-3 isotope-item cat-{{ $product->cat_id }}">
                        @include('frontend.partials.product-card', ['product' => $product])
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state-box text-center">
                <h4 class="mb-2">Catalog is being stocked</h4>
                <p class="text-muted mb-4">Check back soon for new releases.</p>
                <a href="{{ route('product-grids') }}" class="btn btn-outline-neutral">Browse Store</a>
            </div>
        @endif
    </div>
</section>

@if($posts->isNotEmpty())
<section class="shop-blog modern-section">
    <div class="container">
        <div class="section-header-row">
            <div>
                <span class="section-eyebrow">Journal</span>
                <h2>Latest Stories</h2>
            </div>
            <a href="{{ route('blog') }}" class="section-link">All articles <i class="fa fa-arrow-right ml-1"></i></a>
        </div>
        <div class="row">
            @foreach($posts as $post)
                <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                    <div class="shop-single-blog h-100">
                        <img src="{{ $post->photo }}" alt="{{ $post->title }}">
                        <div class="content text-left p-4">
                            <p class="date mb-2">{{ $post->created_at->format('M d, Y') }}</p>
                            <a href="{{ route('blog.detail', $post->slug) }}" class="title d-block mb-3">{{ $post->title }}</a>
                            <a href="{{ route('blog.detail', $post->slug) }}" class="more-btn">Read article <i class="fa fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@include('frontend.layouts.newsletter')
@endsection
