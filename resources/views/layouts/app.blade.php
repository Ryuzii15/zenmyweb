<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZenNews - Premium Journalism</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-container">
            <a href="{{ route('home') }}" class="brand-logo">
                <span class="logo-text">ZenNews</span>
            </a>
            
            <nav class="main-nav">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                <!-- Categories Dropdown or List could go here, for now just simple links if we had specific pages, otherwise search is key -->
                <a href="{{ route('news.search') }}">Discover</a>
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="btn-clean">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-clean">Login</a>
                @endauth
            </nav>

            <div class="header-search">
                <form action="{{ route('news.search') }}" method="GET">
                    <input type="text" name="q" placeholder="Search news..." value="{{ request('q') }}">
                    <button type="submit"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>
    </header>

    <main class="site-main">
        @if(session('success'))
            <div class="container">
                <div class="alert-toast">
                    {{ session('success') }}
                    <button onclick="this.parentElement.remove()">×</button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-content">
            <div class="footer-brand">
                <h3>ZenNews</h3>
                <p>Delivering the latest stories with a premium reading experience.</p>
            </div>
            <div class="footer-links">
                <a href="#">About Us</a>
                <a href="#">Contact</a>
                <a href="#">Privacy Policy</a>
            </div>
            <div class="footer-social">
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} ZenNews. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
