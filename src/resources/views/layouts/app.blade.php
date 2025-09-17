<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'FashionablyLate')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <header class="header">
        <h1 class="logo">FashionablyLate</h1>
    </header>

    <main class="content">
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
