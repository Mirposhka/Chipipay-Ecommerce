@extends('frontend.layouts.master')
@section('title', config('app.name') . ' | Modern Online Store')
@section('main-content')

<!-- Hero Section -->
@if(count($banners) > 0)
    <section id="Gslider" class="carousel slide hero-carousel" data-ride="carousel">
        @if(count($banners) > 1)
            <ol class="carousel-indicators">
                @foreach($banners as $key => $banner)
                    <li data-target="#Gslider" data-slide-to="{{$key}}" class="{{ $key == 0 ? 'active' : '' }}"></li>
                @endforeach
            </ol>
        @endif
        <div class="carousel-inner" role="listbox">
            @foreach($banners as $key => $banner)
                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                    <img class="first-slide" src="{{$banner->photo}}" alt="{{$banner->title}}">
                    <div class="carousel-caption text-left">
                        <span class="hero-eyebrow">Featured Release</span>
                        <h1>{{$banner->title}}</h1>
                        <p>{!! \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($banner->description)), 160) !!}</p>
                        <div class="hero-actions">
                            <a class="btn btn-brand" href="{{route('product-grids')}}" role="button">Shop Collection <i class="fa fa-arrow-right ml-2"></i></a>
                            <a class="btn hero-btn-ghost" href="#new-arrivals" role="button">New Arrivals</a>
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
    <section class="editorial-hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 col-12 mb-4 mb-lg-0">
                    <span class="hero-tag">New Season Catalog</span>
                    <h1 class="editorial-hero-title">Everyday essentials, curated with restraint.</h1>
                    <p class="editorial-hero-lead">Discover quality products with transparent pricing, real-time stock visibility, and fast doorstep delivery.</p>
                    <div class="hero-actions">
                        <a href="{{route('product-grids')}}" class="btn btn-brand">Explore Products <i class="fa fa-arrow-right ml-2"></i></a>
                        @guest
                            <a href="{{route('register.form')}}" class="btn btn-outline-neutral">Create Account</a>
                        @else
                            <a href="{{route('order.track')}}" class="btn btn-outline-neutral">Track an Order</a>
                        @endguest
                    </div>
                    <div class="hero-proof">
                        <div><strong>Free Shipping</strong><span>Orders over $100</span></div>
                        <div><strong>30-Day Returns</strong><span>Hassle-free policy</span></div>
                        <div><strong>Live Tracking</strong><span>Every shipment</span></div>
                    </div>
                </div>
                <div class="col-lg-5 col-12">
                    <div class="editorial-hero-card">
                        <div class="hero-card-header">
                            <span class="hero-card-label">Store Highlights</span>
                            <span class="hero-status-pill">Open 24/7</span>
                        </div>
                        <ul class="hero-checklist">
                            <li>
                                <i class="ti-package"></i>
                                <div>
                                    <strong>Real-time inventory</strong>
                                    <span>Accurate stock counts before checkout.</span>
                                </div>
                            </li>
                            <li>
                                <i class="ti-tag"></i>
                                <div>
                                    <strong>Promo &amp; coupon ready</strong>
                                    <span>Apply discount codes directly in your cart.</span>
                                </div>
                            </li>
                            <li>
                                <i class="ti-truck"></i>
                                <div>
                                    <strong>Instant order tracking</strong>
                                    <span>Follow your order from placement to delivery.</span>
                                </div>
                            </li>
                        </ul>
                        <a href="{{route('product-grids')}}" class="hero-card-link">Browse all departments <i class="fa fa-arrow-right ml-1"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif
<!--/ End Hero Section -->

<!-- Shop by Category -->
@php $smallBanners = $category_lists->take(3); @endphp
@if($smallBanners->isNotEmpty())
<section class="modern-section">
    <div class="container">
        <div class="section-header-row">
            <div>
                <h2>Shop by Category</h2>
                <p class="section-subtitle">Explore collections organized by department.</p>
            </div>
            <a href="{{route('product-grids')}}" class="section-link">All categories <i class="fa fa-arrow-right ml-1"></i></a>
        </div>
        <div class="row">
            @foreach($smallBanners as $cat)
                <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                    <a href="{{route('product-cat', $cat->slug)}}" class="category-card">
                        @if($cat->photo)
                            <img src="{{$cat->photo}}" alt="{{$cat->title}}">
                        @else
                            <div class="category-card-placeholder"></div>
                        @endif
                        <div class="category-card-overlay">
                            <h3>{{$cat->title}}</h3>
                            <span>Shop now <i class="fa fa-arrow-right ml-1"></i></span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
<!-- End Shop by Category -->

<!-- New Arrivals -->
<section id="new-arrivals" class="product-area modern-section modern-section-surface">
    <div class="container">
        <div class="section-header-row">
            <div>
                <h2>New Arrivals</h2>
                <p class="section-subtitle">Freshly added items across the catalog.</p>
            </div>
            <a href="{{route('product-grids')}}" class="section-link">View all products <i class="fa fa-arrow-right ml-1"></i></a>
        </div>

        @if($category_lists->isNotEmpty() && $product_lists->isNotEmpty())
            <div class="filter-bar filter-tope-group" role="tablist" aria-label="Filter products by category">
                <button type="button" class="filter-pill how-active1" data-filter="*">All</button>
                @foreach($category_lists as $cat)
                    <button type="button" class="filter-pill" data-filter=".cat-{{$cat->id}}">{{$cat->title}}</button>
                @endforeach
            </div>
        @endif

        @if($product_lists->isNotEmpty())
            <div class="row isotope-grid" id="myTabContent">
                @foreach($product_lists as $product)
                    @php
                        $photos = explode(',', $product->photo);
                        $after_discount = $product->price - ($product->price * ($product->discount ?? 0)) / 100;
                    @endphp
                    <div class="col-sm-6 col-md-4 col-lg-3 isotope-item cat-{{$product->cat_id}}">
                        <div class="single-product">
                            <div class="product-img">
                                <a href="{{route('product-detail', $product->slug)}}">
                                    <img class="default-img" src="{{$photos[0]}}" alt="{{$product->title}}">
                                    <img class="hover-img" src="{{$photos[0]}}" alt="{{$product->title}}">
                                    @if($product->stock <= 0)
                                        <span class="out-of-stock">Sold Out</span>
                                    @elseif($product->condition == 'new')
                                        <span class="new">New</span>
                                    @elseif($product->condition == 'hot')
                                        <span class="hot">Popular</span>
                                    @elseif($product->discount > 0)
                                        <span class="price-dec">-{{$product->discount}}%</span>
                                    @endif
                                </a>
                                <div class="button-head">
                                    <div class="product-action">
                                        <a data-toggle="modal" data-target="#productModal-{{$product->id}}" title="Quick View" href="#"><i class="ti-eye"></i><span>Quick View</span></a>
                                        <a title="Add to Wishlist" href="{{route('add-to-wishlist', $product->slug)}}"><i class="ti-heart"></i><span>Wishlist</span></a>
                                    </div>
                                    <div class="product-action-2">
                                        <a title="Add to cart" href="{{route('add-to-cart', $product->slug)}}">Add to Cart</a>
                                    </div>
                                </div>
                            </div>
                            <div class="product-content">
                                <h3><a href="{{route('product-detail', $product->slug)}}">{{$product->title}}</a></h3>
                                <div class="product-price">
                                    <span>${{number_format($after_discount, 2)}}</span>
                                    @if($product->discount > 0)
                                        <del>${{number_format($product->price, 2)}}</del>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state-box text-center">
                <h4 class="mb-2">Catalog is getting stocked</h4>
                <p class="text-muted mb-4">New products will appear here as soon as they are published in the admin panel.</p>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{route('product.create')}}" class="btn btn-brand">Add First Product</a>
                    @endif
                @else
                    <a href="{{route('contact')}}" class="btn btn-outline-neutral">Contact Store</a>
                @endauth
            </div>
        @endif
    </div>
</section>
<!-- End New Arrivals -->

<!-- Featured Spotlight -->
@if($featured->isNotEmpty())
<section class="modern-section">
    <div class="container">
        <div class="row">
            @foreach($featured as $data)
                @php $photo = explode(',', $data->photo); @endphp
                <div class="col-lg-6 col-md-6 col-12 mb-4 mb-md-0">
                    <div class="spotlight-card">
                        <img src="{{$photo[0]}}" alt="{{$data->title}}">
                        <div class="spotlight-content">
                            @if(optional($data->cat_info)->title)
                                <span class="spotlight-kicker">{{$data->cat_info->title}}</span>
                            @endif
                            <h3>{{$data->title}}</h3>
                            @if($data->discount > 0)
                                <p>Save up to {{$data->discount}}% on this featured pick.</p>
                            @endif
                            <a href="{{route('product-detail', $data->slug)}}" class="btn btn-brand">Shop Now <i class="fa fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
<!-- End Featured Spotlight -->

<!-- Popular Products -->
@php $hotProducts = $product_lists->where('condition', 'hot'); @endphp
@if($hotProducts->isNotEmpty())
<section class="product-area most-popular modern-section modern-section-surface">
    <div class="container">
        <div class="section-header-row">
            <div>
                <h2>Popular Right Now</h2>
                <p class="section-subtitle">Most-requested products from shoppers.</p>
            </div>
            <a href="{{route('product-grids')}}" class="section-link">Explore all <i class="fa fa-arrow-right ml-1"></i></a>
        </div>
        <div class="owl-carousel popular-slider">
            @foreach($hotProducts as $product)
                @php
                    $photo = explode(',', $product->photo);
                    $after_discount = $product->price - ($product->price * ($product->discount ?? 0)) / 100;
                @endphp
                <div class="single-product">
                    <div class="product-img">
                        <a href="{{route('product-detail', $product->slug)}}">
                            <img class="default-img" src="{{$photo[0]}}" alt="{{$product->title}}">
                            <img class="hover-img" src="{{$photo[0]}}" alt="{{$product->title}}">
                        </a>
                        <div class="button-head">
                            <div class="product-action">
                                <a data-toggle="modal" data-target="#productModal-{{$product->id}}" title="Quick View" href="#"><i class="ti-eye"></i><span>Quick View</span></a>
                                <a title="Add to Wishlist" href="{{route('add-to-wishlist', $product->slug)}}"><i class="ti-heart"></i><span>Wishlist</span></a>
                            </div>
                            <div class="product-action-2">
                                <a href="{{route('add-to-cart', $product->slug)}}">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                    <div class="product-content">
                        <h3><a href="{{route('product-detail', $product->slug)}}">{{$product->title}}</a></h3>
                        <div class="product-price">
                            <span>${{number_format($after_discount, 2)}}</span>
                            @if($product->discount > 0)
                                <del>${{number_format($product->price, 2)}}</del>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
<!-- End Popular Products -->

<!-- Store Guarantees Bar -->
<section class="guarantees-band">
    <div class="container">
        <div class="row">
            <div class="col-lg-3 col-sm-6 col-12 mb-3 mb-lg-0">
                <div class="guarantee-item">
                    <i class="ti-truck"></i>
                    <div>
                        <h4>Free Shipping</h4>
                        <p>On orders over $100</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-12 mb-3 mb-lg-0">
                <div class="guarantee-item">
                    <i class="ti-reload"></i>
                    <div>
                        <h4>30-Day Returns</h4>
                        <p>Simple exchange &amp; refunds</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-12 mb-3 mb-sm-0">
                <div class="guarantee-item">
                    <i class="ti-shield"></i>
                    <div>
                        <h4>Verified Quality</h4>
                        <p>Curated, authentic catalog</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 col-12">
                <div class="guarantee-item">
                    <i class="ti-headphone-alt"></i>
                    <div>
                        <h4>Responsive Support</h4>
                        <p>Direct help when you need it</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- End Store Guarantees Bar -->

<!-- From Our Journal -->
@if($posts->isNotEmpty())
<section class="shop-blog modern-section">
    <div class="container">
        <div class="section-header-row">
            <div>
                <h2>From the Journal</h2>
                <p class="section-subtitle">Product guides, updates, and notes from the team.</p>
            </div>
            <a href="{{route('blog')}}" class="section-link">All articles <i class="fa fa-arrow-right ml-1"></i></a>
        </div>
        <div class="row">
            @foreach($posts as $post)
                <div class="col-lg-4 col-md-6 col-12 mb-4 mb-lg-0">
                    <div class="shop-single-blog h-100">
                        <img src="{{$post->photo}}" alt="{{$post->title}}">
                        <div class="content text-left p-4">
                            <p class="date mb-2">{{$post->created_at->format('M d, Y')}}</p>
                            <a href="{{route('blog.detail', $post->slug)}}" class="title d-block mb-3">{{$post->title}}</a>
                            <a href="{{route('blog.detail', $post->slug)}}" class="more-btn">Read article <i class="fa fa-arrow-right ml-1"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
<!-- End Journal -->

@include('frontend.layouts.newsletter')

<!-- Quick View Modals -->
@foreach($product_lists as $product)
    @php
        $photos = explode(',', $product->photo);
        $rate = (float) ($product->getReview->avg('rate') ?? 0);
        $rate_count = $product->getReview->count();
        $after_discount = $product->price - ($product->price * ($product->discount ?? 0)) / 100;
    @endphp
    <div class="modal fade" id="productModal-{{$product->id}}" tabindex="-1" role="dialog" aria-labelledby="productModalTitle-{{$product->id}}" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span class="ti-close" aria-hidden="true"></span></button>
                </div>
                <div class="modal-body">
                    <div class="row no-gutters">
                        <div class="col-lg-6 col-md-12 col-12">
                            <div class="product-gallery">
                                <div class="quickview-slider-active">
                                    @foreach($photos as $img)
                                        <div class="single-slider">
                                            <img src="{{$img}}" alt="{{$product->title}}">
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-12 col-12">
                            <div class="quickview-content">
                                <h2 id="productModalTitle-{{$product->id}}">{{$product->title}}</h2>
                                <div class="quickview-ratting-review">
                                    <div class="quickview-ratting-wrap">
                                        <div class="quickview-ratting">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="{{ $rate >= $i ? 'yellow ' : '' }}fa fa-star"></i>
                                            @endfor
                                        </div>
                                        <a href="{{route('product-detail', $product->slug)}}#reviews"> ({{$rate_count}} {{ \Illuminate\Support\Str::plural('review', $rate_count) }})</a>
                                    </div>
                                    <div class="quickview-stock">
                                        @if($product->stock > 0)
                                            <span><i class="fa fa-check-circle-o"></i> {{$product->stock}} in stock</span>
                                        @else
                                            <span><i class="fa fa-times-circle-o text-danger"></i> Out of stock</span>
                                        @endif
                                    </div>
                                </div>
                                <h3>
                                    @if($product->discount > 0)
                                        <small><del class="text-muted">${{number_format($product->price, 2)}}</del></small>
                                    @endif
                                    ${{number_format($after_discount, 2)}}
                                </h3>
                                <div class="quickview-peragraph">
                                    <p>{!! html_entity_decode($product->summary) !!}</p>
                                </div>
                                <form action="{{route('single-add-to-cart')}}" method="POST" class="mt-4">
                                    @csrf
                                    <input type="hidden" name="slug" value="{{$product->slug}}">
                                    <div class="quantity">
                                        <div class="input-group">
                                            <div class="button minus">
                                                <button type="button" class="btn btn-primary btn-number" disabled="disabled" data-type="minus" data-field="quant[1]" aria-label="Decrease quantity">
                                                    <i class="ti-minus"></i>
                                                </button>
                                            </div>
                                            <input type="text" name="quant[1]" class="input-number" data-min="1" data-max="{{ max(1, $product->stock) }}" value="1" aria-label="Quantity">
                                            <div class="button plus">
                                                <button type="button" class="btn btn-primary btn-number" data-type="plus" data-field="quant[1]" aria-label="Increase quantity">
                                                    <i class="ti-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="add-to-cart">
                                        <button type="submit" class="btn btn-brand" @if($product->stock <= 0) disabled @endif>{{ $product->stock > 0 ? 'Add to Cart' : 'Out of Stock' }}</button>
                                        <a href="{{route('add-to-wishlist', $product->slug)}}" class="btn min" aria-label="Add to wishlist"><i class="ti-heart"></i></a>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
<!-- Modal end -->
@endsection

@push('styles')
    <style>
        /* Editorial Fallback Hero */
        .editorial-hero {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 72px 0;
        }
        .hero-tag {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--brand);
            background: var(--brand-soft);
            border: 1px solid #99f6e4;
            border-radius: 999px;
            padding: 5px 12px;
            margin-bottom: 18px;
        }
        .editorial-hero-title {
            font-size: clamp(32px, 4.4vw, 52px);
            font-weight: 700;
            line-height: 1.12;
            letter-spacing: -0.03em;
            color: var(--ink);
            margin-bottom: 16px;
        }
        .editorial-hero-lead {
            font-size: 16px;
            line-height: 1.65;
            color: var(--muted);
            max-width: 540px;
            margin-bottom: 28px;
        }
        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 36px;
        }
        .hero-proof {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            max-width: 520px;
        }
        .hero-proof strong {
            display: block;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--ink);
        }
        .hero-proof span {
            font-size: 12.5px;
            color: var(--subtle);
        }
        .editorial-hero-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 28px;
            box-shadow: var(--shadow-sm);
        }
        .hero-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid var(--border);
        }
        .hero-card-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--ink);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .hero-status-pill {
            font-size: 11.5px;
            font-weight: 600;
            color: var(--brand);
            background: var(--brand-soft);
            padding: 3px 10px;
            border-radius: 999px;
        }
        .hero-checklist {
            list-style: none;
            margin: 0 0 22px;
            padding: 0;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        .hero-checklist li {
            display: flex;
            gap: 14px;
            align-items: flex-start;
        }
        .hero-checklist li i {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--surface-alt);
            color: var(--ink);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 16px;
        }
        .hero-checklist li strong {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--ink);
            margin-bottom: 2px;
        }
        .hero-checklist li span {
            font-size: 13px;
            color: var(--muted);
        }
        .hero-card-link {
            display: inline-flex;
            align-items: center;
            font-size: 13.5px;
            font-weight: 600;
            color: var(--brand);
        }
        .hero-card-link:hover { color: var(--brand-hover); }

        /* Banner Carousel Hero */
        .hero-carousel .carousel-inner,
        .hero-carousel .carousel-item {
            height: 520px;
            background: #0f172a;
            position: relative;
        }
        .hero-carousel .carousel-item::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(15, 23, 42, 0.82) 0%, rgba(15, 23, 42, 0.22) 72%);
            pointer-events: none;
        }
        .hero-carousel .carousel-inner img {
            width: 100% !important;
            height: 100%;
            object-fit: cover;
        }
        .hero-carousel .carousel-caption {
            z-index: 2;
            top: 50%;
            bottom: auto;
            transform: translateY(-50%);
            max-width: 580px;
            left: 8%;
            right: 8%;
            padding: 0;
        }
        .hero-eyebrow {
            display: inline-block;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #5eead4;
            margin-bottom: 12px;
        }
        .hero-carousel .carousel-caption h1 {
            font-size: clamp(30px, 4.2vw, 50px);
            font-weight: 700;
            letter-spacing: -0.025em;
            line-height: 1.12;
            color: #ffffff;
            margin-bottom: 14px;
        }
        .hero-carousel .carousel-caption p {
            font-size: 15.5px;
            color: rgba(255, 255, 255, 0.88);
            margin-bottom: 24px;
        }
        .hero-btn-ghost {
            background: rgba(255, 255, 255, 0.12) !important;
            border-color: rgba(255, 255, 255, 0.35) !important;
            color: #ffffff !important;
        }
        .hero-btn-ghost:hover { background: rgba(255, 255, 255, 0.22) !important; }
        .hero-carousel .carousel-indicators { bottom: 20px; }

        /* Modern Sections */
        .modern-section { padding: 68px 0; }
        .modern-section-surface {
            background: var(--surface);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }
        .section-header-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-end;
            gap: 12px;
            margin-bottom: 28px;
        }
        .section-header-row h2 {
            font-size: clamp(22px, 2.4vw, 28px);
            font-weight: 700;
            letter-spacing: -0.02em;
            color: var(--ink);
            margin-bottom: 4px;
        }
        .section-link {
            font-size: 13.5px;
            font-weight: 600;
            color: var(--brand);
            display: inline-flex;
            align-items: center;
        }
        .section-link:hover { color: var(--brand-hover); }

        /* Category Cards */
        .category-card {
            display: block;
            position: relative;
            border-radius: var(--radius);
            overflow: hidden;
            aspect-ratio: 16 / 10;
            background: #1e293b;
            border: 1px solid var(--border);
        }
        .category-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }
        .category-card:hover img { transform: scale(1.04); }
        .category-card-placeholder { width: 100%; height: 100%; background: #1e293b; }
        .category-card-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.05) 35%, rgba(15, 23, 42, 0.78) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 22px;
        }
        .category-card-overlay h3 {
            color: #ffffff;
            font-size: 19px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        .category-card-overlay span {
            color: rgba(255, 255, 255, 0.88);
            font-size: 13px;
            font-weight: 500;
        }

        /* Filter Pills */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 8px;
        }
        .filter-pill {
            background: #ffffff;
            color: var(--muted);
            border: 1px solid var(--border-strong);
            border-radius: 999px;
            padding: 7px 16px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .filter-pill:hover { border-color: var(--ink); color: var(--ink); }
        .filter-pill.how-active1 {
            background: var(--ink);
            color: #ffffff;
            border-color: var(--ink);
        }

        /* Featured Spotlight Cards */
        .spotlight-card {
            position: relative;
            border-radius: var(--radius-lg);
            overflow: hidden;
            min-height: 300px;
            background: #0f172a;
            display: flex;
            align-items: flex-end;
        }
        .spotlight-card img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.7;
        }
        .spotlight-content {
            position: relative;
            z-index: 2;
            width: 100%;
            padding: 28px;
            background: linear-gradient(180deg, transparent 0%, rgba(15, 23, 42, 0.85) 100%);
            color: #ffffff;
        }
        .spotlight-kicker {
            display: inline-block;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #5eead4;
            margin-bottom: 6px;
        }
        .spotlight-content h3 { color: #ffffff; font-size: 22px; font-weight: 700; margin-bottom: 6px; }
        .spotlight-content p { color: rgba(255, 255, 255, 0.85); font-size: 13.5px; margin-bottom: 16px; }

        /* Guarantees Band */
        .guarantees-band {
            background: #ffffff;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 36px 0;
        }
        .guarantee-item {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .guarantee-item i {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: var(--surface-alt);
            color: var(--ink);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }
        .guarantee-item h4 { font-size: 14px; font-weight: 600; color: var(--ink); margin: 0 0 2px; }
        .guarantee-item p { font-size: 12.5px; color: var(--muted); margin: 0; }

        @media (max-width: 767px) {
            .editorial-hero { padding: 48px 0; }
            .hero-proof { grid-template-columns: 1fr; gap: 10px; }
            .hero-carousel .carousel-inner,
            .hero-carousel .carousel-item { height: 380px; }
            .modern-section { padding: 48px 0; }
        }
    </style>
@endpush

@push('scripts')
    <script>
        var $topeContainer = $('.isotope-grid');
        var $filter = $('.filter-tope-group');

        $filter.on('click', 'button', function () {
            var filterValue = $(this).attr('data-filter');
            if ($topeContainer.data('isotope')) {
                $topeContainer.isotope({ filter: filterValue });
            }
            $filter.find('button').removeClass('how-active1');
            $(this).addClass('how-active1');
        });

        $(window).on('load', function () {
            if ($topeContainer.length && $.fn.isotope) {
                $topeContainer.isotope({
                    itemSelector: '.isotope-item',
                    layoutMode: 'fitRows',
                    percentPosition: true,
                    masonry: { columnWidth: '.isotope-item' }
                });
            }
        });
    </script>
@endpush
