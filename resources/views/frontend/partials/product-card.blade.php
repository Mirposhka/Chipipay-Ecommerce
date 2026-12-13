@php
    $photos = explode(',', (string) $product->photo);
    $afterDiscount = (float) $product->price * (1 - ((float) ($product->discount ?? 0)) / 100);
    $reviews = $product->relationLoaded('getReview') ? $product->getReview : collect();
    $avgRate = round((float) ($reviews->avg('rate') ?? 0), 1);
    $revCount = $reviews->count();
@endphp
<div class="single-product">
    <div class="product-img">
        <a href="{{ route('product-detail', $product->slug) }}">
            <img class="default-img" src="{{ $photos[0] ?? '' }}" alt="{{ $product->title }}">
            <img class="hover-img" src="{{ $photos[1] ?? ($photos[0] ?? '') }}" alt="{{ $product->title }}">
            @if($product->stock <= 0)
                <span class="out-of-stock">Sold Out</span>
            @elseif($product->discount > 0)
                <span class="price-dec">-{{ $product->discount }}%</span>
            @elseif($product->condition === 'new')
                <span class="new">New</span>
            @elseif($product->condition === 'hot')
                <span class="hot">Popular</span>
            @endif
        </a>
    </div>
    <div class="product-content">
        <div class="product-card-meta">
            <span>{{ optional($product->cat_info)->title ?? 'Catalog' }}</span>
            @if($revCount > 0)
                <span class="product-card-rating"><i class="fa fa-star"></i> {{ number_format($avgRate, 1) }} ({{ $revCount }})</span>
            @else
                <span>{{ $product->stock > 0 ? 'In stock' : 'Sold out' }}</span>
            @endif
        </div>
        <h3><a href="{{ route('product-detail', $product->slug) }}">{{ $product->title }}</a></h3>
        <div class="product-price">
            <span>₱{{ number_format($afterDiscount, 2) }}</span>
            @if($product->discount > 0)
                <del>₱{{ number_format($product->price, 2) }}</del>
            @endif
        </div>
        <div class="product-card-actions">
            @if($product->stock > 0)
                <a href="{{ route('add-to-cart', $product->slug) }}" class="btn btn-brand btn-sm flex-grow-1">Add to Bag</a>
            @else
                <button type="button" class="btn btn-outline-neutral btn-sm flex-grow-1" disabled>Sold Out</button>
            @endif
            <a href="{{ route('add-to-wishlist', $product->slug) }}" class="btn btn-outline-neutral btn-sm" aria-label="Save {{ $product->title }} to wishlist" title="Save to wishlist">
                <i class="fa fa-heart-o"></i>
            </a>
        </div>
    </div>
</div>
