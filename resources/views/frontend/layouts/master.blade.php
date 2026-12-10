<!DOCTYPE html>
<html lang="en">
<head>
	@include('frontend.layouts.head')
</head>
<body class="js">
	@include('frontend.layouts.notification')
	<!-- Header -->
	@include('frontend.layouts.header')
	<!--/ End Header -->
	<main>
		@yield('main-content')
	</main>
	@include('frontend.layouts.footer')
</body>
</html>