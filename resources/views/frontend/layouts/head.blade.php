<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="csrf-token" content="{{ csrf_token() }}">
@yield('meta')
<title>@yield('title', config('app.name'))</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<link rel="manifest" href="{{ asset('manifest.json') }}">
<link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/bootstrap.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/magnific-popup.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/font-awesome.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/jquery.fancybox.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/themify-icons.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/niceselect.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/flex-slider.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/owl-carousel.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/slicknav.min.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/jquery-ui.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/reset.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/responsive.css') }}">
<link rel="stylesheet" href="{{ asset('frontend/css/chipipay.css') }}">
@stack('styles')
