<!-- Meta Tags -->
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="csrf-token" content="{{ csrf_token() }}">
@yield('meta')
<!-- Title Tag -->
<title>@yield('title', config('app.name'))</title>
<!-- Web Font -->
<link href="https://fonts.googleapis.com/css?family=Poppins:400,500,600,700&display=swap" rel="stylesheet">

<!-- StyleSheets -->
<link rel="manifest" href="/manifest.json">
<link rel="stylesheet" href="{{asset('frontend/css/bootstrap.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/magnific-popup.min.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/font-awesome.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/jquery.fancybox.min.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/themify-icons.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/niceselect.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/flex-slider.min.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/owl-carousel.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/slicknav.min.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/jquery-ui.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/reset.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/style.css')}}">
<link rel="stylesheet" href="{{asset('frontend/css/responsive.css')}}">
<style>
    :root {
        --bg: #ffffff;
        --surface: #f8fafc;
        --surface-alt: #f1f5f9;
        --ink: #0f172a;
        --muted: #475569;
        --subtle: #64748b;
        --border: #e2e8f0;
        --border-strong: #cbd5e1;
        --accent: #0f172a;
        --accent-hover: #1e293b;
        --brand: #0f766e;
        --brand-hover: #115e59;
        --brand-soft: #f0fdfa;
        --promo: #b45309;
        --danger: #dc2626;
        --success: #15803d;
        --radius-sm: 6px;
        --radius: 10px;
        --radius-lg: 16px;
        --shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.05);
        --shadow-sm: 0 4px 12px rgba(15, 23, 42, 0.06);
        --shadow-md: 0 12px 28px rgba(15, 23, 42, 0.09);
    }

    html { scroll-behavior: smooth; }
    body {
        font-family: 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        color: var(--ink);
        background: var(--bg);
        -webkit-font-smoothing: antialiased;
    }

    a:focus-visible,
    button:focus-visible,
    input:focus-visible,
    select:focus-visible,
    textarea:focus-visible {
        outline: 2px solid var(--brand) !important;
        outline-offset: 2px;
    }

    /* Flash Toast Banner */
    .site-alert {
        margin: 0;
        border: 0;
        border-radius: 0;
        font-size: 13.5px;
        font-weight: 500;
        padding: 12px 44px 12px 20px;
    }
    .site-alert.alert-success { background: #ecfdf5; color: #065f46; border-bottom: 1px solid #a7f3d0; }
    .site-alert.alert-danger { background: #fef2f2; color: #991b1b; border-bottom: 1px solid #fecaca; }

    /* Modern Header & Navigation */
    .header.shop {
        background: var(--bg);
        border-bottom: 1px solid var(--border);
    }
    .header.shop .topbar {
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        padding: 8px 0;
        font-size: 12.5px;
    }
    .header.shop .topbar .list-main li {
        color: var(--muted);
        border-color: var(--border);
        font-size: 12.5px;
    }
    .header.shop .topbar .list-main li i { color: var(--brand); }
    .header.shop .topbar .list-main li a { color: var(--muted); font-weight: 500; }
    .header.shop .topbar .list-main li a:hover { color: var(--ink); }

    .header.shop .middle-inner {
        padding: 16px 0;
        background: var(--bg);
    }
    .header.shop .logo {
        float: none;
        margin: 0;
        display: flex;
        align-items: center;
    }
    .header.shop .logo .brand-wordmark {
        font-size: 20px;
        font-weight: 700;
        letter-spacing: -0.03em;
        color: var(--ink);
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .header.shop .logo .brand-dot {
        width: 9px;
        height: 9px;
        border-radius: 999px;
        background: var(--brand);
        display: inline-block;
    }
    .header.shop .logo img { max-height: 38px; width: auto; }

    .header.shop .search-bar-top { margin-top: 0; text-align: left; }
    .header.shop .search-bar {
        width: 100%;
        max-width: 620px;
        height: 44px;
        line-height: 42px;
        border-radius: 999px;
        border: 1px solid var(--border-strong);
        background: var(--surface);
        overflow: visible;
        display: flex;
        align-items: center;
        margin: 0 auto;
        transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
    }
    .header.shop .search-bar:focus-within {
        background: #fff;
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12);
    }
    .header.shop .search-bar form {
        float: none;
        width: 100%;
        display: flex;
        align-items: center;
    }
    .header.shop .search-bar .nice-select {
        height: 42px;
        line-height: 42px;
        width: 155px;
        flex-shrink: 0;
        border-right: 1px solid var(--border);
        border-radius: 999px 0 0 999px;
        font-size: 13px;
        color: var(--ink);
        text-align: left;
        padding: 0 28px 0 16px;
    }
    .header.shop .search-bar input {
        height: 42px;
        flex: 1;
        width: auto;
        padding: 0 14px;
        font-size: 13.5px;
        color: var(--ink);
        background: transparent;
    }
    .header.shop .search-bar .btnn {
        position: static;
        height: 36px;
        width: 36px;
        line-height: 36px;
        margin-right: 4px;
        border-radius: 999px;
        background: var(--accent);
        color: #fff;
        flex-shrink: 0;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .header.shop .search-bar .btnn:hover { background: var(--brand); }

    .header.shop .right-bar {
        top: 0;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 14px;
    }
    .header.shop .right-bar .sinlge-bar { margin: 0; }
    .header.shop .right-bar .sinlge-bar .single-icon {
        width: 40px;
        height: 40px;
        border-radius: 999px;
        border: 1px solid var(--border);
        background: var(--bg);
        color: var(--ink);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        transition: border-color 0.15s ease, background 0.15s ease;
    }
    .header.shop .right-bar .sinlge-bar .single-icon:hover {
        border-color: var(--ink);
        background: var(--surface);
        color: var(--ink);
    }
    .header.shop .right-bar .sinlge-bar .single-icon .total-count {
        top: -5px;
        right: -5px;
        background: var(--brand);
        color: #fff;
        font-size: 10.5px;
        font-weight: 600;
        min-width: 19px;
        height: 19px;
        line-height: 19px;
    }

    .header.shop .header-inner {
        background: var(--bg);
        border-top: 1px solid var(--border);
    }
    .header.shop .nav li { margin-right: 6px; }
    .header.shop .nav li a {
        color: var(--muted);
        font-size: 13.5px;
        font-weight: 500;
        padding: 13px 14px;
        border-radius: 0;
        position: relative;
        transition: color 0.15s ease;
    }
    .header.shop .nav li.active > a,
    .header.shop .nav li:hover > a {
        background: transparent;
        color: var(--ink);
    }
    .header.shop .nav li.active > a::after {
        content: "";
        position: absolute;
        left: 14px;
        right: 14px;
        bottom: 0;
        height: 2px;
        background: var(--brand);
    }
    .header.shop .nav li .dropdown {
        border: 1px solid var(--border) !important;
        border-radius: var(--radius);
        box-shadow: var(--shadow-md) !important;
        padding: 6px;
        top: 100%;
    }
    .header.shop .nav li .dropdown li a {
        border-radius: var(--radius-sm);
        padding: 8px 12px;
        color: var(--ink);
        font-size: 13px;
    }
    .header.shop .nav li .dropdown li:hover > a {
        background: var(--surface-alt);
        color: var(--brand);
    }
    .header.shop.sticky .header-inner {
        background: rgba(255, 255, 255, 0.96);
        backdrop-filter: blur(8px);
        box-shadow: var(--shadow-xs);
    }

    /* Buttons & Inputs */
    .btn,
    .shopping-cart .btn,
    .shop.checkout .single-widget.get-button .btn,
    .shop.login .form .btn,
    .shop-newsletter .newsletter-inner .btn {
        background: var(--accent);
        color: #ffffff;
        border: 1px solid var(--accent);
        border-radius: var(--radius-sm);
        font-weight: 500;
        font-size: 13.5px;
        letter-spacing: 0.01em;
        padding: 11px 22px;
        transition: background 0.15s ease, border-color 0.15s ease, transform 0.12s ease;
    }
    .btn:hover,
    .shopping-cart .btn:hover,
    .shop.checkout .single-widget.get-button .btn:hover,
    .shop.login .form .btn:hover,
    .shop-newsletter .newsletter-inner .btn:hover {
        background: var(--accent-hover);
        border-color: var(--accent-hover);
        color: #ffffff;
    }
    .btn:disabled { opacity: 0.6; cursor: not-allowed; }
    .btn-brand {
        background: var(--brand) !important;
        border-color: var(--brand) !important;
        color: #ffffff !important;
    }
    .btn-brand:hover {
        background: var(--brand-hover) !important;
        border-color: var(--brand-hover) !important;
    }
    .btn-outline-neutral {
        background: #ffffff !important;
        color: var(--ink) !important;
        border: 1px solid var(--border-strong) !important;
    }
    .btn-outline-neutral:hover {
        background: var(--surface) !important;
        border-color: var(--ink) !important;
        color: var(--ink) !important;
    }

    /* Modern Breadcrumbs */
    .breadcrumbs {
        background: var(--surface);
        border-bottom: 1px solid var(--border);
        padding: 16px 0;
    }
    .breadcrumbs .bread-list li a {
        color: var(--muted);
        font-size: 13px;
        font-weight: 500;
    }
    .breadcrumbs .bread-list li.active a { color: var(--ink); font-weight: 600; }

    /* Modern Product Cards */
    .single-product {
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        margin-top: 24px;
        transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
    }
    .single-product:hover {
        border-color: var(--border-strong);
        box-shadow: var(--shadow-sm);
        transform: translateY(-2px);
    }
    .single-product .product-img {
        background: var(--surface);
        aspect-ratio: 4 / 5;
        overflow: hidden;
        position: relative;
    }
    .single-product .product-img a img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .single-product:hover .product-img a img { transform: scale(1.03); }
    .single-product .product-img span.price-dec,
    .single-product .product-img span.hot,
    .single-product .product-img span.new,
    .single-product .product-img span.out-of-stock {
        top: 12px;
        left: 12px;
        right: auto;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.03em;
        line-height: 1.4;
        height: auto;
        text-transform: uppercase;
    }
    .single-product .product-img span.new { background: var(--ink); color: #fff; }
    .single-product .product-img span.hot { background: var(--brand); color: #fff; }
    .single-product .product-img span.price-dec { background: var(--promo); color: #fff; }
    .single-product .product-img span.out-of-stock { background: var(--danger); color: #fff; }
    .single-product .product-img .button-head {
        background: rgba(255, 255, 255, 0.96);
        border-top: 1px solid var(--border);
        height: 46px;
        padding: 0 12px;
    }
    .single-product .product-img .product-action-2 a {
        color: var(--ink);
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.02em;
    }
    .single-product .product-img .product-action-2 a:hover { color: var(--brand); }
    .single-product .product-content {
        padding: 14px 16px 16px;
        margin-top: 0;
    }
    .single-product .product-content h3 {
        line-height: 1.4;
        margin-bottom: 6px;
    }
    .single-product .product-content h3 a {
        font-size: 14.5px;
        font-weight: 600;
        color: var(--ink);
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .single-product .product-content h3 a:hover { color: var(--brand); }
    .single-product .product-content .product-price {
        font-variant-numeric: tabular-nums;
        display: flex;
        align-items: baseline;
        gap: 8px;
    }
    .single-product .product-content .product-price span {
        font-size: 15px;
        font-weight: 600;
        color: var(--ink);
    }
    .single-product .product-content .product-price del,
    .single-product .product-content .product-price span.old {
        font-size: 13px;
        color: var(--subtle);
        font-weight: 400;
    }

    /* Section Headings */
    .section-title { margin-bottom: 32px; }
    .section-title h2 {
        font-size: clamp(22px, 2.4vw, 30px);
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--ink);
        padding-bottom: 0;
        margin-bottom: 6px;
    }
    .section-title h2::before { display: none; }
    .section-subtitle {
        color: var(--muted);
        font-size: 14.5px;
        margin: 0;
    }

    /* Cards, Shopping Dropdown, Empty States */
    .header.shop .shopping-item {
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-md);
    }
    .shop-single-blog {
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        background: var(--bg);
        box-shadow: none !important;
        transition: border-color 0.18s ease, box-shadow 0.18s ease;
    }
    .shop-single-blog:hover {
        border-color: var(--border-strong);
        box-shadow: var(--shadow-sm) !important;
    }
    .shop-single-blog img {
        width: 100%;
        aspect-ratio: 16 / 10;
        object-fit: cover;
    }
    .empty-state-box {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius-lg);
        padding: 48px 24px;
    }

    /* Newsletter Band */
    .shop-newsletter {
        background: var(--surface);
        border-top: 1px solid var(--border);
        padding: 64px 0;
    }
    .shop-newsletter .inner-top { border: none; padding: 0; }
    .shop-newsletter .inner h4 {
        font-size: 24px;
        font-weight: 700;
        letter-spacing: -0.02em;
        color: var(--ink);
        text-transform: none;
        margin-bottom: 8px;
    }
    .shop-newsletter .inner p { color: var(--muted); font-size: 14.5px; margin-bottom: 24px; }
    .shop-newsletter .inner p span { color: var(--brand); font-weight: 600; }
    .shop-newsletter .newsletter-inner {
        display: flex;
        max-width: 500px;
        margin: 0 auto;
        gap: 8px;
    }
    .shop-newsletter .newsletter-inner input {
        flex: 1;
        width: auto;
        height: 48px;
        border-radius: var(--radius-sm);
        border: 1px solid var(--border-strong);
        padding: 0 16px;
        background: #fff;
    }
    .shop-newsletter .newsletter-inner .btn {
        position: static;
        height: 48px;
        border-radius: var(--radius-sm);
        padding: 0 24px;
        white-space: nowrap;
    }

    /* Modern Footer */
    .footer {
        background: #0b1120;
        color: #cbd5e1;
    }
    .footer .footer-top { padding: 64px 0 44px; }
    .footer .single-footer h4 {
        color: #ffffff;
        font-size: 14px;
        font-weight: 600;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        margin-bottom: 18px;
    }
    .footer .single-footer.about .text,
    .footer .single-footer.links ul li a,
    .footer .single-footer.social .contact ul li,
    .footer .single-footer.social .contact ul li a {
        color: #94a3b8;
        font-size: 13.5px;
    }
    .footer .single-footer.links ul li a:hover,
    .footer .single-footer.social .contact ul li a:hover { color: #ffffff; padding-left: 0; }
    .footer .single-footer.about .call a { color: #5eead4; font-weight: 600; }
    .footer .copyright { border-top: 1px solid rgba(255, 255, 255, 0.08); }
    .footer .copyright .inner { border: none; padding: 20px 0; }
    .footer .copyright p { color: #94a3b8; font-size: 13px; }

    /* Form Controls Consistency */
    .shop.checkout .form .form-group input,
    .shop.checkout .form .form-group select,
    .contact-us .form-main .form-group input,
    .contact-us .form-main .form-group textarea {
        background: var(--surface);
        border: 1px solid var(--border-strong);
        border-radius: var(--radius-sm);
        color: var(--ink);
        transition: border-color 0.15s ease, background 0.15s ease, box-shadow 0.15s ease;
    }
    .shop.checkout .form .form-group input:focus,
    .shop.checkout .form .form-group select:focus,
    .contact-us .form-main .form-group input:focus,
    .contact-us .form-main .form-group textarea:focus {
        background: #fff;
        border-color: var(--brand);
        box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.12);
    }

    /* Shop Sidebar, Cart, Checkout & Product Detail Polish */
    .shop-sidebar .single-widget {
        background: var(--bg);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 22px;
        margin-bottom: 20px;
    }
    .shop-sidebar .single-widget .title {
        font-size: 14px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--ink);
        border-bottom: 1px solid var(--border);
        padding-bottom: 12px;
        margin-bottom: 16px;
    }
    .shop-top {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 14px 18px;
    }
    .shopping-cart .table.shopping-summery {
        border: 1px solid var(--border);
        border-radius: var(--radius);
        overflow: hidden;
        background: #fff;
    }
    .shopping-summery thead {
        background: var(--ink) !important;
        color: #fff;
    }
    .shopping-summery thead th {
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.05em;
        border: none;
        padding: 14px 16px;
    }
    .shopping-cart .total-amount .right,
    .shop.checkout .order-details {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 24px;
    }
    .shop.checkout .checkout-form {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        padding: 28px;
    }
    .shop.checkout .checkout-form h2 {
        font-size: 22px;
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .shop.single .product-des .short h4 {
        font-size: 26px;
        font-weight: 700;
        letter-spacing: -0.02em;
    }
    .shop.single .nav-tabs .nav-link.active {
        background: var(--ink);
        color: #fff;
        border-radius: var(--radius-sm);
    }
    .contact-us .form-main,
    .contact-us .single-head {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: var(--radius);
        box-shadow: var(--shadow-xs);
    }
    .pagination .page-link {
        color: var(--ink);
        border-color: var(--border);
        border-radius: var(--radius-sm);
        margin: 0 3px;
    }
    .pagination .page-item.active .page-link {
        background: var(--ink);
        border-color: var(--ink);
        color: #fff;
    }

    /* Multilevel dropdown */
    .dropdown-submenu { position: relative; }
    .dropdown-submenu > a:after {
        content: "\f0da";
        float: right;
        border: none;
        font-family: 'FontAwesome';
    }
    .dropdown-submenu > .dropdown-menu {
        top: 0;
        left: 100%;
        margin-top: 0;
        margin-left: 0;
    }

    @media (max-width: 767px) {
        .shop-newsletter .newsletter-inner { flex-direction: column; }
        .header.shop .search-bar-top { display: none; }
    }
</style>
@stack('styles')
