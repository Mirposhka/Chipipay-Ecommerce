@php $mode = $viewMode ?? 'grid'; @endphp
@extends('frontend.layouts.master')

@section('title', config('app.name') . ' | Shop')

@section('main-content')
    <div class="breadcrumbs">
        <div class="container">
            <div class="bread-inner">
                <ul class="bread-list">
                    <li><a href="{{ route('home') }}">Home<i class="ti-arrow-right"></i></a></li>
                    <li class="active">Shop</li>
                </ul>
            </div>
        </div>
    </div>

    <form action="{{ route('shop.filter') }}" method="POST">
        @csrf
        <input type="hidden" name="view_mode" value="{{ $mode }}">
        <section class="product-area shop-sidebar shop section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-4 col-12">
                        <div class="shop-sidebar">
                            <div class="single-widget category">
                                <h3 class="title">Categories</h3>
                                <ul class="categor-list">
                                    @foreach(App\Models\Category::getAllParentWithChild() ?? [] as $cat_info)
                                        <li>
                                            <a href="{{ route('product-cat', $cat_info->slug) }}">{{ $cat_info->title }}</a>
                                            @if($cat_info->child_cat->count() > 0)
                                                <ul>
                                                    @foreach($cat_info->child_cat as $sub_menu)
                                                        <li><a href="{{ route('product-sub-cat', [$cat_info->slug, $sub_menu->slug]) }}">{{ $sub_menu->title }}</a></li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="single-widget range">
                                <h3 class="title">Filter by Price</h3>
                                <div class="price-filter">
                                    <div class="price-filter-inner">
                                        @php $maxPrice = (int) ceil((float) DB::table('products')->max('price')) ?: 5000; @endphp
                                        <div id="slider-range" data-min="0" data-max="{{ $maxPrice }}"></div>
                                        <div class="product_filter">
                                            <button type="submit" class="filter_button">Apply</button>
                                            <div class="label-input">
                                                <span>Range:</span>
                                                <input type="text" id="amount" readonly>
                                                <input type="hidden" name="price_range" id="price_range" value="{{ request('price', '') }}">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            @php $brands = DB::table('brands')->where('status', 'active')->orderBy('title', 'ASC')->get(); @endphp
                            @if($brands->isNotEmpty())
                                <div class="single-widget category">
                                    <h3 class="title">Brands</h3>
                                    <ul class="categor-list">
                                        @foreach($brands as $brand)
                                            <li><a href="{{ route('product-brand', $brand->slug) }}">{{ $brand->title }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            @if(!empty($recent_products) && count($recent_products) > 0)
                                <div class="single-widget recent-post">
                                    <h3 class="title">Recently Added</h3>
                                    @foreach($recent_products as $recent)
                                        @php
                                            $rPhoto = explode(',', (string) $recent->photo)[0] ?? '';
                                            $rFinal = (float) $recent->price * (1 - ((float) ($recent->discount ?? 0)) / 100);
                                        @endphp
                                        <div class="single-post first">
                                            <div class="image">
                                                <img src="{{ $rPhoto }}" alt="{{ $recent->title }}">
                                            </div>
                                            <div class="content">
                                                <h5><a href="{{ route('product-detail', $recent->slug) }}">{{ $recent->title }}</a></h5>
                                                <p class="price">
                                                    @if($recent->discount > 0)
                                                        <del class="text-muted mr-1">₱{{ number_format($recent->price, 2) }}</del>
                                                    @endif
                                                    ₱{{ number_format($rFinal, 2) }}
                                                </p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-lg-9 col-md-8 col-12">
                        @php
                            $totalProducts = $products instanceof \Illuminate\Pagination\LengthAwarePaginator ? $products->total() : count($products);
                            $resetRoute = $mode === 'list' ? 'product-lists' : 'product-grids';
                        @endphp
                        <div class="shop-top d-flex flex-wrap align-items-center justify-content-between" style="gap: 12px;">
                            <div class="d-flex flex-wrap align-items-center" style="gap: 16px;">
                                <span class="small font-weight-bold" style="color: var(--ink);">
                                    {{ $totalProducts }} {{ \Illuminate\Support\Str::plural('Product', $totalProducts) }}
                                    @if(request()->filled('search'))
                                        for &ldquo;{{ request('search') }}&rdquo;
                                    @endif
                                </span>
                                <div class="shop-shorter">
                                    <div class="single-shorter">
                                        <label>Show:</label>
                                        <select class="show" name="show" onchange="this.form.submit();">
                                            <option value="">Default</option>
                                            @foreach([9, 15, 21, 30] as $n)
                                                <option value="{{ $n }}" {{ (string) request('show') === (string) $n ? 'selected' : '' }}>{{ sprintf('%02d', $n) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="single-shorter">
                                        <label>Sort:</label>
                                        <select class="sortBy" name="sortBy" onchange="this.form.submit();">
                                            <option value="">Newest</option>
                                            <option value="title" {{ request('sortBy') === 'title' ? 'selected' : '' }}>Name</option>
                                            <option value="price" {{ request('sortBy') === 'price' ? 'selected' : '' }}>Price (Low-High)</option>
                                        </select>
                                    </div>
                                </div>
                                @if(request()->hasAny(['price', 'sortBy', 'show', 'search', 'category', 'brand']))
                                    <a href="{{ route($resetRoute) }}" class="small font-weight-bold" style="color: var(--brand);">Clear filters</a>
                                @endif
                            </div>
                            <ul class="view-mode">
                                <li class="{{ $mode === 'grid' ? 'active' : '' }}">
                                    <a href="{{ route('product-grids', request()->query()) }}" aria-label="Grid view"><i class="fa fa-th-large"></i></a>
                                </li>
                                <li class="{{ $mode === 'list' ? 'active' : '' }}">
                                    <a href="{{ route('product-lists', request()->query()) }}" aria-label="List view"><i class="fa fa-th-list"></i></a>
                                </li>
                            </ul>
                        </div>

                        <div class="row">
                            @forelse($products as $product)
                                @if($mode === 'list')
                                    @php
                                        $photos = explode(',', (string) $product->photo);
                                        $afterDiscount = (float) $product->price * (1 - ((float) ($product->discount ?? 0)) / 100);
                                    @endphp
                                    <div class="col-12">
                                        <div class="row align-items-center mx-0 product-list-card">
                                            <div class="col-lg-4 col-md-5 col-sm-6 px-0">
                                                <div class="single-product mt-0 border-0 shadow-none">
                                                    <div class="product-img" style="border-radius: var(--radius-sm);">
                                                        <a href="{{ route('product-detail', $product->slug) }}">
                                                            <img class="default-img" src="{{ $photos[0] ?? '' }}" alt="{{ $product->title }}">
                                                            @if($product->stock <= 0)
                                                                <span class="out-of-stock">Sold Out</span>
                                                            @elseif($product->discount > 0)
                                                                <span class="price-dec">-{{ $product->discount }}%</span>
                                                            @endif
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-8 col-md-7 col-12 pt-3 pt-md-0 pl-md-4">
                                                <div class="product-card-meta mb-1">
                                                    <span>{{ optional($product->cat_info)->title ?? 'Catalog' }}</span>
                                                    <span>{{ $product->stock > 0 ? $product->stock . ' in stock' : 'Out of stock' }}</span>
                                                </div>
                                                <h3 class="h5 font-weight-bold mb-2">
                                                    <a href="{{ route('product-detail', $product->slug) }}" style="color: var(--ink);">{{ $product->title }}</a>
                                                </h3>
                                                <div class="mb-2">
                                                    <span class="font-weight-bold" style="font-size: 17px; color: var(--ink);">₱{{ number_format($afterDiscount, 2) }}</span>
                                                    @if($product->discount > 0)
                                                        <del class="ml-2 text-muted">₱{{ number_format($product->price, 2) }}</del>
                                                    @endif
                                                </div>
                                                <p class="mb-3" style="color: var(--muted); font-size: 14px;">
                                                    {!! \Illuminate\Support\Str::limit(strip_tags(html_entity_decode($product->summary)), 180) !!}
                                                </p>
                                                <div class="d-flex flex-wrap" style="gap: 8px;">
                                                    @if($product->stock > 0)
                                                        <a href="{{ route('add-to-cart', $product->slug) }}" class="btn btn-brand btn-sm">Add to Bag</a>
                                                    @else
                                                        <button type="button" class="btn btn-outline-neutral btn-sm" disabled>Sold Out</button>
                                                    @endif
                                                    <a href="{{ route('product-detail', $product->slug) }}" class="btn btn-outline-neutral btn-sm">Details</a>
                                                    <a href="{{ route('add-to-wishlist', $product->slug) }}" class="btn btn-outline-neutral btn-sm" aria-label="Save to wishlist"><i class="fa fa-heart-o"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="col-lg-4 col-md-6 col-12">
                                        @include('frontend.partials.product-card', ['product' => $product])
                                    </div>
                                @endif
                            @empty
                                <div class="col-12 mt-4">
                                    <div class="empty-state-box text-center">
                                        <h4 class="mb-2">No products match your search</h4>
                                        <p class="text-muted mb-4">Try clearing active filters or browsing all items.</p>
                                        <a href="{{ route($resetRoute) }}" class="btn btn-brand">Reset Filters</a>
                                    </div>
                                </div>
                            @endforelse
                        </div>

                        @if($products instanceof \Illuminate\Pagination\LengthAwarePaginator)
                            <div class="d-flex justify-content-center mt-4">
                                {{ $products->appends(request()->query())->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </form>
@endsection

@push('scripts')
<script>
    $(function() {
        var $slider = $("#slider-range");
        if ($slider.length) {
            var maxVal = parseInt($slider.data('max'), 10) || 5000;
            var minVal = parseInt($slider.data('min'), 10) || 0;
            var raw = $.trim($("#price_range").val());
            var parts = raw ? raw.split('-') : [minVal, maxVal];
            $slider.slider({
                range: true,
                min: minVal,
                max: maxVal,
                values: [parseInt(parts[0], 10) || minVal, parseInt(parts[1], 10) || maxVal],
                slide: function(_, ui) {
                    $("#amount").val('₱' + ui.values[0] + ' - ₱' + ui.values[1]);
                    $("#price_range").val(ui.values[0] + '-' + ui.values[1]);
                }
            });
            $("#amount").val('₱' + $slider.slider("values", 0) + ' - ₱' + $slider.slider("values", 1));
        }
    });
</script>
@endpush
