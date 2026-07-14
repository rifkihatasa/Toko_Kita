@extends('layouts.app')

@section('title', 'Dasbor Admin - Toko Kita')

@section('content')
<div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
    <div>
        <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 5px; flex-wrap: wrap;">
            <h1 style="font-size: 28px; font-weight: 800; margin: 0;">Selamat Datang, Administrator</h1>
            <form action="{{ route('admin.run-scheduler') }}" method="POST" style="margin: 0; display: inline;">
                @csrf
                <button type="submit" class="btn btn-secondary btn-sm" style="border-radius: 8px; font-size: 11px; padding: 6px 12px; background: hsl(var(--primary)); color: white; border: none; cursor: pointer;" title="Jalankan platform scheduler sekarang">
                    <i class="fa-solid fa-clock-rotate-left"></i> Jalankan Scheduler
                </button>
            </form>
        </div>
        <p style="color: hsl(var(--text-secondary)); font-size: 15px;">Kelola platform Toko Kita, lakukan rekonsiliasi keuangan, moderate ulasan produk, dan analisis data UMKM secara menyeluruh.</p>
    </div>
    
    <!-- Platform-wide Exports -->
    <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
        <div style="font-weight: 700; font-size: 13px; color: hsl(var(--text-secondary)); text-transform: uppercase; margin-right: 5px;">
            <i class="fa-solid fa-file-export"></i> Ekspor Laporan:
        </div>
        <!-- PDF Group -->
        <div style="display: flex; gap: 6px;">
            <a href="{{ route('report.products.pdf') }}" class="btn btn-primary btn-sm" style="border-radius: 8px; font-size: 11px; padding: 6px 10px; background: #dc2626; color: white;">
                <i class="fa-solid fa-file-pdf"></i> Produk (PDF)
            </a>
            <a href="{{ route('report.sales.pdf') }}" class="btn btn-primary btn-sm" style="border-radius: 8px; font-size: 11px; padding: 6px 10px; background: #dc2626; color: white;">
                <i class="fa-solid fa-file-pdf"></i> Penjualan (PDF)
            </a>
            <a href="{{ route('report.payments.pdf') }}" class="btn btn-primary btn-sm" style="border-radius: 8px; font-size: 11px; padding: 6px 10px; background: #dc2626; color: white;">
                <i class="fa-solid fa-file-pdf"></i> Pembayaran (PDF)
            </a>
            <a href="{{ route('report.customers.pdf') }}" class="btn btn-primary btn-sm" style="border-radius: 8px; font-size: 11px; padding: 6px 10px; background: #dc2626; color: white;">
                <i class="fa-solid fa-file-pdf"></i> Customer (PDF)
            </a>
        </div>
        <!-- Excel Group -->
        <div style="display: flex; gap: 6px;">
            <a href="{{ route('report.products.excel') }}" class="btn btn-success btn-sm" style="border-radius: 8px; font-size: 11px; padding: 6px 10px; color: white;">
                <i class="fa-solid fa-file-excel"></i> Produk (Excel)
            </a>
            <a href="{{ route('report.sales.excel') }}" class="btn btn-success btn-sm" style="border-radius: 8px; font-size: 11px; padding: 6px 10px; color: white;">
                <i class="fa-solid fa-file-excel"></i> Penjualan (Excel)
            </a>
            <a href="{{ route('report.payments.excel') }}" class="btn btn-success btn-sm" style="border-radius: 8px; font-size: 11px; padding: 6px 10px; color: white;">
                <i class="fa-solid fa-file-excel"></i> Pembayaran (Excel)
            </a>
            <a href="{{ route('report.customers.excel') }}" class="btn btn-success btn-sm" style="border-radius: 8px; font-size: 11px; padding: 6px 10px; color: white;">
                <i class="fa-solid fa-file-excel"></i> Customer (Excel)
            </a>
            <a href="{{ route('report.orders.excel') }}" class="btn btn-success btn-sm" style="border-radius: 8px; font-size: 11px; padding: 6px 10px; color: white;">
                <i class="fa-solid fa-file-excel"></i> Order (Excel)
            </a>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="kpi-grid" id="kpi-cards-container">
    <div class="kpi-card glass-panel" style="background: white;">
        <div class="kpi-icon primary"><i class="fa-solid fa-coins"></i></div>
        <div>
            <div class="kpi-label">Total Pendapatan</div>
            <div class="kpi-value" id="kpi-omzet">Rp {{ number_format($totalOmzet, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="kpi-card glass-panel" style="background: white;">
        <div class="kpi-icon success"><i class="fa-solid fa-cart-shopping"></i></div>
        <div>
            <div class="kpi-label">Total Order</div>
            <div class="kpi-value" id="kpi-orders">{{ $totalOrders }}</div>
        </div>
    </div>
    <div class="kpi-card glass-panel" style="background: white;">
        <div class="kpi-icon warning"><i class="fa-solid fa-box"></i></div>
        <div>
            <div class="kpi-label">Total Produk</div>
            <div class="kpi-value" id="kpi-products">{{ $totalProducts }}</div>
        </div>
    </div>
    <div class="kpi-card glass-panel" style="background: white;">
        <div class="kpi-icon info"><i class="fa-solid fa-users"></i></div>
        <div>
            <div class="kpi-label">Total Customer</div>
            <div class="kpi-value" id="kpi-customers">{{ $totalCustomers }}</div>
        </div>
    </div>
    <div class="kpi-card glass-panel" style="background: white;">
        <div class="kpi-icon danger"><i class="fa-solid fa-shop"></i></div>
        <div>
            <div class="kpi-label">Total Seller</div>
            <div class="kpi-value" id="kpi-sellers">{{ $totalSellers }}</div>
        </div>
    </div>
</div>

<!-- Charts Grid -->
<div class="charts-grid">
    <!-- Chart 1: Sales Trend -->
    <div class="chart-card glass-panel" style="background: white;">
        <h3 class="chart-title"><i class="fa-solid fa-chart-line" style="color: hsl(var(--primary));"></i> Tren Penjualan Bulanan (Rp)</h3>
        <div style="height: 250px; position: relative;">
            <canvas id="salesTrendChart"></canvas>
        </div>
    </div>

    <!-- Chart 2: Top Selling Products -->
    <div class="chart-card glass-panel" style="background: white;">
        <h3 class="chart-title"><i class="fa-solid fa-chart-bar" style="color: hsl(var(--success));"></i> Top 5 Produk Terlaris</h3>
        <div style="height: 250px; position: relative;">
            <canvas id="topProductsChart"></canvas>
        </div>
    </div>

    <!-- Chart 3: Seller Performance Comparison -->
    <div class="chart-card glass-panel" style="background: white; grid-column: 1 / -1;">
        <h3 class="chart-title"><i class="fa-solid fa-shop" style="color: hsl(var(--secondary));"></i> Perbandingan Omzet dan Performa Toko</h3>
        <div style="height: 280px; position: relative;">
            <canvas id="sellerPerformanceChart"></canvas>
        </div>
    </div>

    <!-- Chart 4: Order Status flow -->
    <div class="chart-card glass-panel" style="background: white;">
        <h3 class="chart-title"><i class="fa-solid fa-arrow-down-short-wide" style="color: hsl(var(--info));"></i> Bagan Status Alur Pesanan</h3>
        <div style="height: 250px; position: relative;">
            <canvas id="orderStatusesChart"></canvas>
        </div>
    </div>

    <!-- Chart 5: Rating Analysis -->
    <div class="chart-card glass-panel" style="background: white;">
        <h3 class="chart-title"><i class="fa-solid fa-star" style="color: hsl(var(--warning));"></i> Analisis Rating & Ulasan</h3>
        <div style="height: 250px; position: relative;">
            <canvas id="ratingAnalysisChart"></canvas>
        </div>
    </div>
</div>

<!-- Latest Orders Table -->
<div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border)); margin-top: 30px;">
    <h2 style="font-size: 20px; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;"><i class="fa-solid fa-list-ul"></i> Transaksi Terakhir di Platform</h2>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Nama Pembeli</th>
                    <th>Toko Penjual</th>
                    <th>Total Transaksi</th>
                    <th>Kurir</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestOrders as $order)
                    <tr>
                        <td><strong style="color: hsl(var(--primary));">{{ $order->invoice_number }}</strong></td>
                        <td>{{ $order->buyer->name }}</td>
                        <td><span style="font-weight: 600;"><i class="fa-solid fa-store"></i> {{ $order->store->name }}</span></td>
                        <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                        <td style="text-transform: uppercase;">{{ $order->shipping_courier }}</td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></td>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: hsl(var(--text-secondary)); padding: 20px 10px;">Belum ada riwayat pesanan belanja di platform.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // 1. Sales Trend
    const trendCtx = document.getElementById('salesTrendChart').getContext('2d');
    const trendData = @json($salesTrend);
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendData.map(item => item.date),
            datasets: [{
                label: 'Omzet Harian (Rp)',
                data: trendData.map(item => item.total),
                borderColor: 'hsl(250, 84%, 54%)',
                backgroundColor: 'rgba(80, 70, 230, 0.1)',
                borderWidth: 3,
                tension: 0.3,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. Top Products
    const topCtx = document.getElementById('topProductsChart').getContext('2d');
    const topData = @json($topProducts);
    new Chart(topCtx, {
        type: 'bar',
        data: {
            labels: topData.map(item => item.name),
            datasets: [{
                label: 'Kuantitas Terjual',
                data: topData.map(item => item.total_sold),
                backgroundColor: 'hsl(142, 70%, 45%)',
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 3. Seller Performance
    const perfCtx = document.getElementById('sellerPerformanceChart').getContext('2d');
    const perfData = @json($sellerPerformance);
    new Chart(perfCtx, {
        type: 'bar',
        data: {
            labels: perfData.map(item => item.store_name),
            datasets: [
                {
                    label: 'Total Omzet (Rp)',
                    data: perfData.map(item => item.total_revenue),
                    backgroundColor: 'rgba(80, 70, 230, 0.75)',
                    yAxisID: 'y'
                },
                {
                    label: 'Jumlah Transaksi',
                    data: perfData.map(item => item.total_orders),
                    backgroundColor: 'rgba(245, 158, 11, 0.75)',
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    title: { display: true, text: 'Omzet Penjualan (Rp)' },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    title: { display: true, text: 'Jumlah Pesanan' },
                    grid: { drawOnChartArea: false }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // 4. Order Statuses
    const statusCtx = document.getElementById('orderStatusesChart').getContext('2d');
    const statusData = @json($orderStatuses);
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: statusData.map(item => item.status.toUpperCase()),
            datasets: [{
                data: statusData.map(item => item.count),
                backgroundColor: [
                    'rgba(245, 158, 11, 0.7)',
                    'rgba(16, 185, 129, 0.7)',
                    'rgba(59, 130, 246, 0.7)',
                    'rgba(139, 92, 246, 0.7)',
                    'rgba(16, 185, 129, 0.95)',
                    'rgba(239, 68, 68, 0.7)',
                    'rgba(239, 68, 68, 0.95)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12, padding: 12 } }
            }
        }
    });

    // 5. Rating Analysis
    const ratingCtx = document.getElementById('ratingAnalysisChart').getContext('2d');
    const ratingData = @json($ratingAnalysis);
    new Chart(ratingCtx, {
        type: 'polarArea',
        data: {
            labels: ratingData.map(item => item.rating + ' Bintang'),
            datasets: [{
                data: ratingData.map(item => item.count),
                backgroundColor: [
                    'rgba(16, 185, 129, 0.7)',
                    'rgba(59, 130, 246, 0.7)',
                    'rgba(245, 158, 11, 0.7)',
                    'rgba(139, 92, 246, 0.7)',
                    'rgba(239, 68, 68, 0.7)'
                ]
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { boxWidth: 12 } }
            }
        }
    });

    // Realtime KPI card updates every 5 minutes (300000 ms)
    setInterval(function() {
        fetch('{{ route('admin.kpi') }}')
            .then(response => response.json())
            .then(data => {
                document.getElementById('kpi-omzet').textContent = data.totalOmzet;
                document.getElementById('kpi-orders').textContent = data.totalOrders;
                document.getElementById('kpi-products').textContent = data.totalProducts;
                document.getElementById('kpi-customers').textContent = data.totalCustomers;
                document.getElementById('kpi-sellers').textContent = data.totalSellers;
                
                // Visual flash to indicate update
                const kpiContainer = document.getElementById('kpi-cards-container');
                kpiContainer.style.opacity = 0.5;
                setTimeout(() => kpiContainer.style.opacity = 1, 300);
            })
            .catch(err => console.error('Gagal memuat data KPI:', err));
    }, 300000);
</script>
@endpush
