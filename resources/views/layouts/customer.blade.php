<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Digital Store - @yield('title', 'Home')</title>
    <link rel="stylesheet" href="{{ asset('css/layoutscss/customerview.css') }}">
    @stack('styles')
</head>
<body>

    <!-- Navbar -->
    <header class="navbar">
        <div class="logo">DigitalStore</div>
        <nav>
            <a href="#">Home</a>
            <a href="#">Products</a>
            <a href="#">Cart</a>
        </nav>
    </header>

    <!-- ပြောင်းလဲမည့် Content -->
    <main class="content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        &copy; {{ date('Y') }} Digital Store. Thanks for shopping with us!
    </footer>

    @stack('scripts')
</body>
</html>