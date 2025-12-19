<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Shop')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

<header class="header">
    <div class="container header-inner">
        <div class="logo">
            MyShop
        </div>

        <nav class="nav">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('products.index') }}">Products</a>
            <a href="#">About</a>
        </nav>
    </div>
</header>

<main class="container">
    @yield('content')
</main>

<footer class="footer">
    © {{ date('Y') }} MyShop. All rights reserved.
</footer>

</body>
</html>
