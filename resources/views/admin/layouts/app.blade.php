<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - DN Auto Admin</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --dn-navy: #01205F;
            --dn-blue: #3273BA;
            --dn-cream: #FAF7F2;
            --dn-light-blue: #E1EBF7;
            --dn-pale-blue: #F5FAFF;
            --dn-off-white: #FFFCF7;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            height: 100%;
            overflow: hidden;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: var(--dn-pale-blue);
            color: var(--dn-navy);
        }
        
        .sidebar {
            min-height: 100vh;
            height: 100vh;
            background: linear-gradient(180deg, var(--dn-navy) 0%, #012554 100%);
            box-shadow: 4px 0 20px rgba(1, 32, 95, 0.1);
            width: 280px;
            position: fixed;
            left: 0;
            top: 0;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-header {
            padding: 2rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.05);
        }
        
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 1rem;
            color: white;
            text-decoration: none;
        }
        
        .sidebar-logo-circle {
            width: 50px;
            height: 50px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--dn-navy);
            font-size: 1.1rem;
        }
        
        .sidebar-title h4 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin: 0;
            font-weight: 700;
        }
        
        .sidebar-title small {
            font-size: 0.75rem;
            opacity: 0.8;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem 1.5rem;
            border-radius: 0;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
            margin: 0.25rem 0;
        }
        
        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border-left-color: var(--dn-blue);
        }
        
        .sidebar .nav-link.active {
            background: rgba(50, 115, 186, 0.2);
            color: white;
            border-left-color: #fff;
            font-weight: 600;
        }
        
        .sidebar .nav-link i {
            width: 24px;
            margin-right: 0.75rem;
        }
        
        .nav-wrapper {
            flex: 1;
            overflow-y: auto;
            padding-bottom: 1rem;
        }
        
        .nav-wrapper::-webkit-scrollbar {
            width: 6px;
        }
        
        .nav-wrapper::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }
        
        .nav-wrapper::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }
        
        .nav-wrapper::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .main-wrapper {
            margin-left: 280px;
            min-height: 100vh;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
        }
        
        .main-content {
            padding: 2rem;
            background: var(--dn-pale-blue);
            flex: 1;
        }
        
        .top-navbar {
            background: white;
            border-bottom: 2px solid var(--dn-light-blue);
            box-shadow: 0 2px 10px rgba(1, 32, 95, 0.05);
            padding: 1.25rem 2rem;
        }
        
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--dn-navy);
            font-family: 'Playfair Display', serif;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--dn-navy);
            font-weight: 500;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--dn-blue), var(--dn-navy));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .stats-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(1, 32, 95, 0.08);
            transition: all 0.3s ease;
            background: white;
            overflow: hidden;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(1, 32, 95, 0.15);
        }
        
        .stats-card .card-body {
            padding: 1.5rem;
        }
        
        .stats-card h6 {
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.75rem;
            color: var(--dn-blue);
        }
        
        .stats-card h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--dn-navy);
        }
        
        .stats-card small {
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .stats-card .icon-bg {
            position: absolute;
            right: 1rem;
            top: 1rem;
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0.15;
            font-size: 2rem;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(1, 32, 95, 0.08);
            background: white;
        }
        
        .card-header {
            background: white;
            border-bottom: 2px solid var(--dn-light-blue);
            padding: 1.25rem 1.5rem;
            border-radius: 15px 15px 0 0 !important;
        }
        
        .card-header h5 {
            font-weight: 700;
            color: var(--dn-navy);
            margin: 0;
            font-family: 'Playfair Display', serif;
        }
        
        .table {
            margin: 0;
        }
        
        .table thead th {
            background: var(--dn-pale-blue);
            color: var(--dn-navy);
            font-weight: 600;
            border: none;
            padding: 1rem;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: var(--dn-pale-blue);
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--dn-light-blue);
        }
        
        .btn {
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: var(--dn-navy);
            border: none;
        }
        
        .btn-primary:hover {
            background: var(--dn-blue);
            transform: translateY(-2px);
        }
        
        .btn-info {
            background: var(--dn-blue);
            border: none;
        }
        
        .btn-info:hover {
            background: var(--dn-navy);
        }
        
        .badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.75rem;
        }
        
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.5rem;
            box-shadow: 0 3px 15px rgba(1, 32, 95, 0.1);
        }
        
        .logout-section {
            margin-top: auto;
            padding: 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(0, 0, 0, 0.1);
        }
        
        .logout-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            width: 100%;
            padding: 0.75rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.3);
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
            }
            
            .d-flex {
                flex-direction: column;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <nav class="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-logo">
                    <div class="sidebar-logo-circle">DN</div>
                    <div class="sidebar-title">
                        <h4>DN Auto</h4>
                        <small>Admin Dashboard</small>
                    </div>
                </a>
            </div>
            
            <div class="nav-wrapper">
                <ul class="nav flex-column pt-3">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.customers.*') ? 'active' : '' }}" href="{{ route('admin.customers.index') }}">
                            <i class="fas fa-users"></i> Customer
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                            <i class="fas fa-shopping-cart"></i> Pesanan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.payments.*') ? 'active' : '' }}" href="{{ route('admin.payments.index') }}">
                            <i class="fas fa-money-bill"></i> Pembayaran
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}" href="{{ route('admin.reports.index') }}">
                            <i class="fas fa-chart-bar"></i> Laporan
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="logout-section">
                <form action="{{ route('admin.logout') }}" method="POST" id="logoutForm">
                    @csrf
                    <button type="submit" class="logout-btn">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </nav>

        <!-- Main Content Wrapper -->
        <div class="main-wrapper">
            <!-- Top Navbar -->
            <nav class="top-navbar">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center">
                    <span class="navbar-brand">@yield('title', 'Dashboard')</span>
                    <div class="d-flex align-items-center gap-3">
                        <!-- Notification Bell -->
                        <div class="dropdown">
                            <button class="btn btn-link position-relative" type="button" id="notificationDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="color: var(--dn-navy); font-size: 1.25rem;">
                                <i class="fas fa-bell"></i>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" id="notificationCount" style="display: none;">
                                    0
                                </span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown" style="min-width: 350px; max-height: 400px; overflow-y: auto;">
                                <li><h6 class="dropdown-header">Notifikasi</h6></li>
                                <li><hr class="dropdown-divider"></li>
                                <li id="notificationList">
                                    <div class="text-center py-3 text-muted">
                                        <small>Tidak ada notifikasi baru</small>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        
                        <div class="user-info">
                            <div class="user-avatar">
                                {{ strtoupper(substr(Auth::guard('admin')->user()->name, 0, 2)) }}
                            </div>
                            <span>{{ Auth::guard('admin')->user()->name }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <div class="main-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Pusher or Laravel Echo for Real-time (Optional - uncomment when needed) -->
{{-- 
<script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>
<script>
// Configure Pusher
window.Echo = new Echo({
    broadcaster: 'pusher',
    key: '{{ env("PUSHER_APP_KEY") }}',
    cluster: '{{ env("PUSHER_APP_CLUSTER") }}',
    forceTLS: true
});

// Listen for new order notifications
window.Echo.channel('admin-notifications')
    .listen('.new-order', (e) => {
        addNotification(e.message, e.url, 'order');
        showToast('Pesanan Baru!', e.message);
    })
    .listen('.payment-uploaded', (e) => {
        addNotification(e.message, e.url, 'payment');
        showToast('Bukti Pembayaran Baru!', e.message);
    });

function addNotification(message, url, type) {
    const list = document.getElementById('notificationList');
    const count = document.getElementById('notificationCount');
    
    // Remove "no notifications" message
    if (list.querySelector('.text-muted')) {
        list.innerHTML = '';
    }
    
    // Add new notification
    const notif = document.createElement('li');
    notif.innerHTML = `
        <a class="dropdown-item" href="${url}">
            <div class="d-flex align-items-start">
                <i class="fas fa-${type === 'order' ? 'shopping-cart' : 'money-bill'} me-2 mt-1" style="color: var(--dn-blue);"></i>
                <div>
                    <small>${message}</small>
                    <br><small class="text-muted">${new Date().toLocaleTimeString('id-ID')}</small>
                </div>
            </div>
        </a>
        <hr class="dropdown-divider">
    `;
    list.insertBefore(notif, list.firstChild);
    
    // Update count
    let currentCount = parseInt(count.textContent) || 0;
    count.textContent = currentCount + 1;
    count.style.display = 'inline';
}

function showToast(title, message) {
    // Simple browser notification
    if ("Notification" in window && Notification.permission === "granted") {
        new Notification(title, { body: message, icon: '/favicon.ico' });
    }
    
    // Or show Bootstrap toast (if you implement it)
    console.log(title + ': ' + message);
}

// Request notification permission
if ("Notification" in window && Notification.permission === "default") {
    Notification.requestPermission();
}
</script>
--}}

@stack('scripts')
</body>
</html>