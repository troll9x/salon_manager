<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Salon Management')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/style.css">
</head>

<body class="dark-theme">
    <div class="app-container">
        <!-- Sidebar -->
        <aside class="sidebar glass-effect">
            <div class="logo">
                <h2>✂ Hair Salon</h2>
            </div>
            <nav class="menu">
                <a href="{{ route('dashboard') }}"
                    class="menu-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">📊 Dashboard</a>
                <a href="{{ route('transactions.create') }}"
                    class="menu-item {{ request()->routeIs('transactions.create') ? 'active' : '' }}">🧾 Nhập Hóa
                    Đơn</a>
                <a href="{{ route('reports.index') }}"
                    class="menu-item {{ request()->routeIs('reports.index') ? 'active' : '' }}">💰 Bảng Lương</a>
                <a href="{{ route('workers.index') }}"
                    class="menu-item {{ request()->routeIs('workers.*') ? 'active' : '' }}">👤 QL Nhân Viên</a>
                <a href="{{ route('services.index') }}"
                    class="menu-item {{ request()->routeIs('services.*') ? 'active' : '' }}">💇 QL Dịch Vụ</a>
                <a href="{{ route('products.index') }}"
                    class="menu-item {{ request()->routeIs('products.*') ? 'active' : '' }}">📦 QL Kho Hàng</a>
                @if(auth()->user()->isSuperAdmin())
                <a href="{{ route('branches.index') }}"
                    class="menu-item {{ request()->routeIs('branches.*') ? 'active' : '' }}">🏢 QL Chi Nhánh</a>
                @endif
                <a href="{{ route('help') }}" class="menu-item {{ request()->routeIs('help') ? 'active' : '' }}">❓ Hỗ
                    trợ</a>

                <form method="POST" action="{{ route('logout') }}" style="margin-top:auto;">
                    @csrf
                    <button type="submit" class="menu-item logout-btn">🚪 Đăng Xuất</button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <div class="topbar">
                <span style="color:var(--text-muted);">Xin chào, <strong
                        style="color:var(--text-main);">{{ auth()->user()->name }}</strong> —
                    {{ auth()->user()->role }}</span>
            </div>
            <div class="content-body">
                @if(session('success'))
                    <div
                        style="background:rgba(16,185,129,0.15); border:1px solid var(--success); border-radius:10px; padding:14px; margin-bottom:20px; color:var(--success);">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div
                        style="background:rgba(239,68,68,0.1); border:1px solid var(--danger); border-radius:10px; padding:14px; margin-bottom:20px; color:var(--danger);">
                        @foreach($errors->all() as $err)
                            <div>⚠ {{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
    @stack('scripts')
</body>

</html>