<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Toko Kita - E-Commerce UMKM')</title>
    
    <!-- CSS Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
    <!-- Material Icons & FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js CDN for visual reports -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @yield('styles')
</head>
<body>

    @auth
        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'penjual')
            <!-- Admin / Penjual Layout with Sidebar -->
            <div class="app-container">
                <aside class="sidebar">
                    <div>
                        <div class="sidebar-logo">
                            <i class="fa-solid sacred-icon fa-bag-shopping"></i>
                            <span>Toko Kita</span>
                        </div>
                        
                        <ul class="sidebar-menu">
                            @if(auth()->user()->role === 'admin')
                                <!-- Admin Menu -->
                                <li class="sidebar-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                                    <a href="{{ route('admin.dashboard') }}">
                                        <i class="fa-solid fa-chart-line"></i> Dashboard
                                    </a>
                                </li>
                                <li class="sidebar-item {{ Route::is('admin.payments') ? 'active' : '' }}">
                                    <a href="{{ route('admin.payments') }}">
                                        <i class="fa-solid fa-receipt"></i> Rekonsiliasi
                                    </a>
                                </li>
                                <li class="sidebar-item {{ Route::is('admin.reviews') ? 'active' : '' }}">
                                    <a href="{{ route('admin.reviews') }}">
                                        <i class="fa-solid fa-comment-medical"></i> Moderasi Ulasan
                                    </a>
                                </li>
                            @else
                                <!-- Penjual Menu -->
                                <li class="sidebar-item {{ Route::is('penjual.dashboard') ? 'active' : '' }}">
                                    <a href="{{ route('penjual.dashboard') }}">
                                        <i class="fa-solid fa-chart-line"></i> Dashboard
                                    </a>
                                </li>
                                <li class="sidebar-item {{ Route::is('penjual.settings') ? 'active' : '' }}">
                                    <a href="{{ route('penjual.settings') }}">
                                        <i class="fa-solid fa-store"></i> Profil Toko
                                    </a>
                                </li>
                                <li class="sidebar-item {{ Route::is('penjual.products*') ? 'active' : '' }}">
                                    <a href="{{ route('penjual.products') }}">
                                        <i class="fa-solid fa-box"></i> Produk & Varian
                                    </a>
                                </li>
                                <li class="sidebar-item {{ Route::is('penjual.orders*') ? 'active' : '' }}">
                                    <a href="{{ route('penjual.orders') }}">
                                        <i class="fa-solid fa-shopping-cart"></i> Pesanan
                                    </a>
                                </li>
                                <li class="sidebar-item {{ Route::is('penjual.vouchers*') ? 'active' : '' }}">
                                    <a href="{{ route('penjual.vouchers') }}">
                                        <i class="fa-solid fa-ticket"></i> Voucher Belanja
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                    
                    <div class="sidebar-footer">
                        <div style="font-size: 13px; color: #cbd5e1; margin-bottom: 8px;">
                            <i class="fa-solid fa-user-circle"></i> {{ auth()->user()->name }} 
                            <span style="font-size: 11px; background: rgba(255,255,255,0.2); padding: 2px 6px; border-radius: 10px; margin-left: 5px;">{{ strtoupper(auth()->user()->role) }}</span>
                        </div>
                        
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm" style="width: 100%; justify-content: center;">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </button>
                        </form>
                    </div>
                </aside>
                
                <main class="main-content">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fa-solid fa-circle-check"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif
                    
                    @yield('content')
                </main>
            </div>
        @else
            <!-- Pembeli Layout with Topbar -->
            @include('layouts.pembeli-nav')
            
            <main style="min-height: calc(100vh - 160px);">
                <div style="max-width: 1400px; margin: 0 auto; padding: 20px;">
                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fa-solid fa-circle-check"></i>
                            <div>{{ session('success') }}</div>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-error">
                            <i class="fa-solid fa-circle-exclamation"></i>
                            <div>{{ session('error') }}</div>
                        </div>
                    @endif
                </div>
                
                @yield('content')
            </main>
            
            <footer>
                <p>&copy; 2026 Toko Kita. Skripsi Web Application - All Rights Reserved.</p>
            </footer>
        @endif
    @else
        <!-- Guest Layout with Topbar -->
        @include('layouts.pembeli-nav')
        
        <main style="min-height: calc(100vh - 160px);">
            <div style="max-width: 1400px; margin: 0 auto; padding: 20px;">
                @if(session('success'))
                    <div class="alert alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        <div>{{ session('success') }}</div>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <div>{{ session('error') }}</div>
                    </div>
                @endif
            </div>
            
            @yield('content')
        </main>
        
        <footer>
            <p>&copy; 2026 Toko Kita. Skripsi Web Application - All Rights Reserved.</p>
        </footer>
    @endauth

    @stack('scripts')
</body>
</html>
