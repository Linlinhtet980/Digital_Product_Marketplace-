<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Admin Panel - @yield('title', 'Dashboard')</title>
    <!-- သက်ဆိုင်ရာ Page အလိုက် CSS အပိုထည့်ရန် နေရာလွတ် -->
    <link rel="stylesheet" href="{{ asset('css/layoutscss/adminview.css') }}">
    @stack('styles')
</head>

<body>

    <div class="admin-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header" id="sidebarToggle">
                <img src="{{ asset('images/logo_png.png') }}" alt="Logo" class="sidebar-logo">
                <h2>Digital Products <br> Marketplace</h2>
            </div>
            <ul>
                <li><a href="{{ route('admin.dashboard') }}"><i class="fas fa-th-large"></i> <span>Dashboard</span></a></li>
                <li><a href="{{ route('products.index') }}"><i class="fas fa-box"></i> <span>Products</span></a></li>
                <li><a href="#"><i class="fas fa-shopping-cart"></i> <span>Sale</span></a></li>
                <li><a href="{{ route('categories.index') }}"><i class="fas fa-tags"></i> <span>Categories</span></a></li>
                <li><a href="#"><i class="fas fa-users"></i> <span>Customers</span></a></li>
                <li><a href="#"><i class="fas fa-clipboard-list"></i> <span>Orders</span></a></li>
                <li><a href="#"><i class="fas fa-chart-line"></i> <span>Analytics</span></a></li>
                <li><a href="#"><i class="fas fa-cog"></i> <span>Settings</span></a></li>
            </ul>
            <div class="admin-profile">
                <div class="profile-info">
                    <img src="https://ui-avatars.com/api/?name=Admin&background=0e76de&color=fff" alt="Admin Avatar" class="profile-img">
                    <div class="profile-text">
                        <h2>Admin Name</h2>
                        <p>Store Manager</p>
                    </div>
                </div>
                <div class="logout-btn">
                    <a href="#"><i class="fas fa-sign-out-alt"></i></a>
                </div>
            </div>
        </aside>

        <!-- Main Panel -->
        <div class="main-panel">
            <!-- အလယ်က ပြောင်းလဲမည့် Content များ ဝင်လာမည့် နေရာ -->
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.getElementById('sidebarToggle').addEventListener('click', function() {
            document.querySelector('.sidebar').classList.toggle('collapsed');
        });
    </script>

    <!-- သက်ဆိုင်ရာ Page အလိုက် JS အပိုထည့်ရန် နေရာလွတ် -->
    @stack('scripts')
</body>

</html>