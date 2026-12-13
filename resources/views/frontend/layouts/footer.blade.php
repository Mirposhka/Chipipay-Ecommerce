@php $settings = Helper::settings(); @endphp
<footer class="footer">
    <div class="footer-top section">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-md-6 col-12">
                    <div class="single-footer about">
                        <div class="logo">
                            <a href="{{ route('home') }}" style="color:#FAF8F5;font-size:21px;font-weight:700;letter-spacing:-0.03em;display:inline-flex;align-items:center;gap:10px;">
                                @php
                                    $logoCandidate = optional($settings)->logo ?: 'images/logo.png';
                                    $resolvedLogo = file_exists(public_path(ltrim($logoCandidate, '/')))
                                        ? ltrim($logoCandidate, '/')
                                        : (file_exists(public_path('images/logo.png')) ? 'images/logo.png' : (file_exists(public_path('Logo.png')) ? 'Logo.png' : null));
                                    $brandInitial = strtoupper(substr(config('app.name', 'C'), 0, 1));
                                @endphp
                                @if($resolvedLogo)
                                    <img src="{{ asset($resolvedLogo) }}" alt="{{ config('app.name') }}" style="width:36px;height:36px;object-fit:contain;flex-shrink:0;">
                                @else
                                    <span style="width:28px;height:28px;border-radius:8px;background:var(--brand);color:#fff;display:inline-flex;align-items:center;justify-content:center;font-family:'DM Serif Display',Georgia,serif;font-size:16px;">{{ $brandInitial }}</span>
                                @endif
                                <span>{{ config('app.name') }}</span>
                            </a>
                        </div>
                        <p class="text">{{ \Illuminate\Support\Str::contains(strtolower((string) optional($settings)->short_des), 'praesent dapibus') ? 'Everyday goods with transparent pricing, live order tracking, and 30-day returns.' : optional($settings)->short_des }}</p>
                        @if(optional($settings)->phone)
                            <p class="call">Customer care<span><a href="tel:{{ $settings->phone }}">{{ $settings->phone }}</a></span></p>
                        @endif
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 col-12">
                    <div class="single-footer links">
                        <h4>Store</h4>
                        <ul>
                            <li><a href="{{ route('product-grids') }}">Shop All</a></li>
                            <li><a href="{{ route('about-us') }}">About</a></li>
                            <li><a href="{{ route('blog') }}">Blog</a></li>
                            <li><a href="{{ route('contact') }}">Contact</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 col-12">
                    <div class="single-footer links">
                        <h4>Account</h4>
                        <ul>
                            <li><a href="{{ route('order.track') }}">Track Order</a></li>
                            <li><a href="{{ route('cart') }}">Shopping Bag</a></li>
                            <li><a href="{{ route('wishlist') }}">Wishlist</a></li>
                            @auth
                                <li><a href="{{ Auth::user()->role === 'admin' ? route('admin') : route('user') }}">{{ Auth::user()->role === 'admin' ? 'Dashboard' : 'My Account' }}</a></li>
                            @else
                                <li><a href="{{ route('login.form') }}">Sign In</a></li>
                            @endauth
                        </ul>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-12">
                    <div class="single-footer social">
                        <h4>Contact</h4>
                        <div class="contact">
                            <ul>
                                @if(optional($settings)->address)<li>{{ $settings->address }}</li>@endif
                                @if(optional($settings)->email)<li><a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a></li>@endif
                                @if(optional($settings)->phone)<li><a href="tel:{{ $settings->phone }}">{{ $settings->phone }}</a></li>@endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="copyright">
        <div class="container">
            <div class="inner">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-12">
                        <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
                    </div>
                    <div class="col-lg-6 col-12 text-lg-right">
                        <p>PayPal &middot; Debit &amp; Credit Cards &middot; Cash on Delivery</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="{{ asset('frontend/js/jquery.min.js') }}"></script>
<script src="{{ asset('frontend/js/jquery-migrate-3.0.0.js') }}"></script>
<script src="{{ asset('frontend/js/jquery-ui.min.js') }}"></script>
<script src="{{ asset('frontend/js/popper.min.js') }}"></script>
<script src="{{ asset('frontend/js/bootstrap.min.js') }}"></script>
<script src="{{ asset('frontend/js/slicknav.min.js') }}"></script>
<script src="{{ asset('frontend/js/owl-carousel.js') }}"></script>
<script src="{{ asset('frontend/js/magnific-popup.js') }}"></script>
<script src="{{ asset('frontend/js/waypoints.min.js') }}"></script>
<script src="{{ asset('frontend/js/finalcountdown.min.js') }}"></script>
<script src="{{ asset('frontend/js/nicesellect.js') }}"></script>
<script src="{{ asset('frontend/js/flex-slider.js') }}"></script>
<script src="{{ asset('frontend/js/scrollup.js') }}"></script>
<script src="{{ asset('frontend/js/onepage-nav.min.js') }}"></script>
<script src="{{ asset('frontend/js/isotope/isotope.pkgd.min.js') }}"></script>
<script src="{{ asset('frontend/js/easing.js') }}"></script>
<script src="{{ asset('frontend/js/active.js') }}"></script>

@stack('scripts')
<script>
    setTimeout(function() {
        $('.alert-success').fadeOut(350);
    }, 4500);
    $(function() {
        $(document).on('click', '.pw-toggle', function() {
            var $input = $($(this).data('target'));
            var showing = $input.attr('type') === 'text';
            $input.attr('type', showing ? 'password' : 'text');
            $(this).attr('aria-label', showing ? 'Show password' : 'Hide password');
            $(this).find('i').toggleClass('fa-eye fa-eye-slash');
        });

        $('.auth-form').on('submit', function() {
            $(this).find('.auth-submit').prop('disabled', true);
        });

        var suggestTimer = null;
        var $searchInput = $('#headerSearchInput');
        var $suggestBox = $('#headerSearchSuggest');

        $searchInput.on('input', function() {
            var q = $.trim($(this).val());
            var cat = $('#headerSearchCategory').val() || '';
            clearTimeout(suggestTimer);
            if (q.length < 2) {
                $suggestBox.removeClass('is-open').empty();
                return;
            }
            suggestTimer = setTimeout(function() {
                $.getJSON("{{ route('product.search.suggest') }}", { q: q, category: cat }, function(items) {
                    if (!items || !items.length) {
                        $suggestBox.html('<div class="search-suggest-empty">No matching products found for "' + $('<div/>').text(q).html() + '".</div>').addClass('is-open');
                        return;
                    }
                    var html = '';
                    $.each(items, function(_, item) {
                        html += '<a class="search-suggest-item" href="' + item.url + '">' +
                            '<img src="' + item.photo + '" alt="">' +
                            '<div class="search-suggest-meta"><strong>' + $('<div/>').text(item.title).html() + '</strong><span>' + $('<div/>').text(item.category).html() + '</span></div>' +
                            '<span class="search-suggest-price">' + item.price + '</span>' +
                        '</a>';
                    });
                    $suggestBox.html(html).addClass('is-open');
                });
            }, 200);
        });

        $(document).on('click', function(e) {
            if (!$(e.target).closest('.search-bar').length) {
                $suggestBox.removeClass('is-open');
            }
        });
    });
</script>
