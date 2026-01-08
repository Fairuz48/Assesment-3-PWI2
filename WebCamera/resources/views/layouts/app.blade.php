<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <title>SnapZ</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body>

@if (!request()->routeIs('login', 'register', 'forgot.password'))
    @include('partials.sidebar')
@endif

<div class="content">
    @yield('content')
</div>

<script src="{{ asset('js/sidebar.js') }}"></script>
@stack('scripts')

</body>
</html>
