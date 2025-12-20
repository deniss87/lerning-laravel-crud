<!DOCTYPE html>
<html>
<head>
    <title>@yield('title', 'Shop')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="page-wrapper">
        <header class="header">
            <div class="container header-inner">
                <div class="logo">
                  <a href="{{ route('home') }}">MyShop</a>
                </div>

                <nav class="nav">
                    <div class="nav-left">
                        <!-- <a href="{{ route('products.show', 1) }}">Products</a> -->
                    </div>

                    <div class="nav-right">
                        @auth
                            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                                @csrf
                                <button type="submit" class="logout-button">
                                    Logout
                                </button>
                            </form>
                        @else
                            <a href="{{ route('login') }}">Sign in</a>
                            <a href="{{ route('register') }}">Sign up</a>
                        @endauth
                    </div>
                </nav>
            </div>
        </header>

        <main class="container content">
            @yield('content')
        </main>

        <footer class="footer">
            © {{ date('Y') }} MyShop. All rights reserved.
        </footer>
    </div>
</body>

</html>
