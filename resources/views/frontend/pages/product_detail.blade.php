@extends('frontend.layouts.master')

@section('meta')
    <meta name="description" content="{{ strip_tags($product_detail->summary) }}">
    <meta property="og:url" content="{{ route('product-detail', $product_detail->slug) }}">
    <meta property="og:type" content="product">
    <meta property="og:title" content="{{ $product_detail->title }}">
    <meta property="og:image" content="{{ explode(',', $product_detail->photo)[0] }}">
    <meta property="og:description" content="{{ strip_tags($product_detail->summary) }}">
@endsection
@section('title', $product_detail->title . ' | ' . config('app.name'))

@section('main-content')
    <div class="breadcrumbs">
        <div class="container">
            <div class="bread-inner">
                <ul class="bread-list">
                    <li><a href="{{ route('home') }}">Home<i class="ti-arrow-right"></i></a></li>
                    <li><a href="{{ route('product-grids') }}">Shop<i class="ti-arrow-right"></i></a></li>
                    @if($product_detail->cat_info)
                        <li><a href="{{ route('product-cat', $product_detail->cat_info->slug) }}">{{ $product_detail->cat_info->title }}<i class="ti-arrow-right"></i></a></li>
                    @endif
                    <li class="active">{{ $product_detail->title }}</li>
                </ul>
            </div>
        </div>
    </div>

    @php
        $photos = explode(',', (string) $product_detail->photo);
        $revCount = $product_detail->getReview->count();
        $avgRate = $revCount > 0 ? round((float) $product_detail->getReview->avg('rate'), 1) : 0;
        $roundedStars = (int) round($avgRate);
        $afterDiscount = (float) $product_detail->price * (1 - ((float) ($product_detail->discount ?? 0)) / 100);
        $activeVariants = $product_detail->activeVariants ?? collect();
        $relatedProducts = ($product_detail->rel_prods ?? collect())->where('id', '!==', $product_detail->id);
    @endphp

    <section class="shop single section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-12 mb-4 mb-lg-0">
                    <div class="product-gallery">
                        <div class="flexslider-thumbnails">
                            <ul class="slides">
                                @foreach($photos as $img)
                                    <li data-thumb="{{ $img }}">
                                        <img src="{{ $img }}" alt="{{ $product_detail->title }}">
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6 col-12">
                    <div class="product-des pdp-buybox">
                        <div class="short">
                            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2" style="gap: 8px;">
                                @if($product_detail->cat_info)
                                    <a href="{{ route('product-cat', $product_detail->cat_info->slug) }}" class="pdp-eyebrow">{{ $product_detail->cat_info->title }}</a>
                                @else
                                    <span class="pdp-eyebrow">Catalog</span>
                                @endif

                                @if($product_detail->stock > 0)
                                    @if($product_detail->stock < 5)
                                        <span class="pdp-stock-pill is-low">Low Stock &middot; {{ $product_detail->stock }} left</span>
                                    @else
                                        <span class="pdp-stock-pill is-in">In Stock</span>
                                    @endif
                                @else
                                    <span class="pdp-stock-pill is-out">Sold Out</span>
                                @endif
                            </div>

                            <h4>{{ $product_detail->title }}</h4>

                            <div class="rating-main">
                                <ul class="rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <li><i class="fa {{ $roundedStars >= $i ? 'fa-star' : 'fa-star-o' }}"></i></li>
                                    @endfor
                                </ul>
                                <a href="#reviews" class="total-review">
                                    {{ $revCount > 0 ? number_format($avgRate, 1) . ' · ' . $revCount . ' ' . \Illuminate\Support\Str::plural('Review', $revCount) : 'No reviews yet' }}
                                </a>
                            </div>

                            <div class="pdp-price-row">
                                <span class="pdp-price-current">₱{{ number_format($afterDiscount, 2) }}</span>
                                @if($product_detail->discount > 0)
                                    <s class="pdp-price-old">₱{{ number_format($product_detail->price, 2) }}</s>
                                    <span class="pdp-save-pill">Save {{ $product_detail->discount }}%</span>
                                @endif
                            </div>

                            <div class="description">{!! $product_detail->summary !!}</div>
                        </div>

                        <div class="product-buy mt-4">
                            <form action="{{ route('single-add-to-cart') }}" method="POST">
                                @csrf
                                <input type="hidden" name="slug" value="{{ $product_detail->slug }}">

                                @if($activeVariants->isNotEmpty())
                                    <div class="size mb-4">
                                        <h4 class="pdp-field-label mb-2">Select Option</h4>
                                        <div class="d-flex flex-wrap" style="gap: 8px;">
                                            @foreach($activeVariants as $vIdx => $variant)
                                                @php $vPrice = $variant->effectivePrice($product_detail); @endphp
                                                <label class="pdp-variant-option {{ $variant->stock <= 0 ? 'is-disabled' : '' }}">
                                                    <input type="radio" name="variant_id" value="{{ $variant->id }}"
                                                        data-price="{{ number_format($vPrice, 2) }}"
                                                        data-stock="{{ $variant->stock }}"
                                                        {{ $variant->stock <= 0 ? 'disabled' : ($vIdx === 0 ? 'checked' : '') }}>
                                                    <span>{{ $variant->label }} <small class="text-muted">({{ $variant->stock > 0 ? $variant->stock . ' left' : 'Sold out' }})</small></span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @elseif($product_detail->size)
                                    <div class="size mb-4">
                                        <h4 class="pdp-field-label">Available Sizes</h4>
                                        <ul class="pdp-size-list">
                                            @foreach(explode(',', $product_detail->size) as $size)
                                                <li><span class="pdp-size-chip">{{ trim($size) }}</span></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <div class="d-flex flex-wrap align-items-end" style="gap: 12px;">
                                    <div class="quantity m-0">
                                        <h6 class="pdp-field-label mb-2">Quantity</h6>
                                        <div class="input-group">
                                            <div class="button minus">
                                                <button type="button" class="btn btn-primary btn-number" disabled="disabled" data-type="minus" data-field="quant[1]" aria-label="Decrease quantity">
                                                    <i class="ti-minus"></i>
                                                </button>
                                            </div>
                                            <input type="text" name="quant[1]" class="input-number" data-min="1" data-max="{{ max(1, $product_detail->stock) }}" value="1" id="quantity" aria-label="Quantity">
                                            <div class="button plus">
                                                <button type="button" class="btn btn-primary btn-number" data-type="plus" data-field="quant[1]" aria-label="Increase quantity">
                                                    <i class="ti-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="add-to-cart m-0 d-flex flex-grow-1" style="gap: 10px;">
                                        <button type="submit" class="btn btn-brand flex-grow-1" @if($product_detail->stock <= 0) disabled @endif>
                                            {{ $product_detail->stock > 0 ? 'Add to Bag' : 'Out of Stock' }}
                                        </button>
                                        <a href="{{ route('add-to-wishlist', $product_detail->slug) }}" class="btn btn-outline-neutral min" aria-label="Save to wishlist" title="Save to wishlist"><i class="ti-heart"></i></a>
                                    </div>
                                </div>
                            </form>

                            <div class="pdp-trust-list mt-4">
                                <div class="pdp-trust-item">
                                    <i class="ti-truck"></i>
                                    <div>
                                        <strong>Free standard shipping over ₱1,500</strong>
                                        <span>Flat-rate shipping &amp; live tracking on every order.</span>
                                    </div>
                                </div>
                                <div class="pdp-trust-item">
                                    <i class="ti-reload"></i>
                                    <div>
                                        <strong>30-day returns &amp; exchanges</strong>
                                        <span>Easy returns in original condition within 30 days.</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="product-info">
                        <ul class="nav nav-tabs" id="pdpTabs" role="tablist">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#description" role="tab">Description</a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#reviews" role="tab">Reviews ({{ $revCount }})</a></li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade show active" id="description" role="tabpanel">
                                <div class="tab-single">
                                    <div class="single-des">{!! $product_detail->description !!}</div>
                                </div>
                            </div>

                            <div class="tab-pane fade" id="reviews" role="tabpanel">
                                <div class="tab-single review-panel">
                                    <div class="comment-review mb-4">
                                        <h5>Write a Review</h5>
                                        @auth
                                            <form class="form mt-3" method="post" action="{{ route('review.store', $product_detail->slug) }}">
                                                @csrf
                                                <div class="mb-2">
                                                    <div class="rating_box">
                                                        <div class="star-rating">
                                                            <div class="star-rating__wrap">
                                                                @for($s = 5; $s >= 1; $s--)
                                                                    <input class="star-rating__input" id="star-rating-{{ $s }}" type="radio" name="rate" value="{{ $s }}" {{ $s === 5 ? 'checked' : '' }}>
                                                                    <label class="star-rating__ico fa fa-star-o" for="star-rating-{{ $s }}" title="{{ $s }} stars"></label>
                                                                @endfor
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @error('rate')
                                                        <span class="text-danger small d-block">{{ $message }}</span>
                                                    @enderror
                                                </div>
                                                <div class="form-group">
                                                    <textarea name="review" rows="4" class="form-control" placeholder="Share your experience with this product..." required></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-brand">Submit Review</button>
                                            </form>
                                        @else
                                            <div class="guest-prompt-box">
                                                <p class="mb-2">Sign in to leave a verified product review.</p>
                                                <a href="{{ route('login.form') }}" class="btn btn-brand btn-sm mr-2">Sign In</a>
                                                <a href="{{ route('register.form') }}" class="btn btn-outline-neutral btn-sm">Create Account</a>
                                            </div>
                                        @endauth
                                    </div>

                                    <div class="ratting-main">
                                        @if($revCount > 0)
                                            <div class="avg-ratting mb-3">
                                                <h4>{{ number_format($avgRate, 1) }} <span>/ 5</span></h4>
                                                <span>Based on {{ $revCount }} {{ \Illuminate\Support\Str::plural('review', $revCount) }}</span>
                                            </div>
                                            @foreach($product_detail->getReview as $data)
                                                @php
                                                    $reviewerName = optional($data->user_info)->name ?? 'Customer';
                                                    $reviewerPhoto = optional($data->user_info)->photo ?: asset('backend/img/avatar.png');
                                                @endphp
                                                <div class="single-rating">
                                                    <div class="rating-author">
                                                        <img src="{{ $reviewerPhoto }}" alt="{{ $reviewerName }}">
                                                    </div>
                                                    <div class="rating-des">
                                                        <h6>{{ $reviewerName }}</h6>
                                                        <div class="ratings">
                                                            <ul class="rating">
                                                                @for($i = 1; $i <= 5; $i++)
                                                                    <li><i class="fa {{ $data->rate >= $i ? 'fa-star' : 'fa-star-o' }}"></i></li>
                                                                @endfor
                                                            </ul>
                                                            <div class="rate-count">(<span>{{ $data->rate }}</span>)</div>
                                                        </div>
                                                        <p>{{ $data->review }}</p>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <p class="text-muted mb-0">No customer reviews yet.</p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if($relatedProducts->isNotEmpty())
        <section class="product-area modern-section modern-section-surface">
            <div class="container">
                <div class="section-header-row">
                    <div>
                        <span class="section-eyebrow">More to Explore</span>
                        <h2>Related Products</h2>
                    </div>
                </div>
                <div class="row">
                    @foreach($relatedProducts->take(4) as $rel)
                        <div class="col-lg-3 col-md-6 col-12">
                            @include('frontend.partials.product-card', ['product' => $rel])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('scripts')
<script>
    $(document).on('change', 'input[name="variant_id"]', function () {
        var price = $(this).data('price');
        var stock = parseInt($(this).data('stock'), 10) || 1;
        if (price) {
            $('.pdp-price-current').text('₱' + price);
        }
        $('#quantity').attr('data-max', Math.max(1, stock));
    });
</script>
@endpush
