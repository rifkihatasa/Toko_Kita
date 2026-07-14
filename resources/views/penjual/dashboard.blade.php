@extends('layouts.app')

@section('title', 'Dasbor Penjual - Toko Kita')

@section('content')
<div style="margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
    <div>
        <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 5px;">Selamat Datang, {{ auth()->user()->name }}</h1>
        <p style="color: hsl(var(--text-secondary)); font-size: 15px;">Kelola toko <strong>{{ $store->name }}</strong> Anda, pantau pesanan masuk, dan analisis tren bisnis Anda.</p>
    </div>
    
    <!-- Report Download Shortcuts -->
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
        <div class="kpi-icon primary"><i class="fa-solid fa-money-bill-wave"></i></div>
        <div>
            <div class="kpi-label">Pendapatan Bersih</div>
            <div class="kpi-value" id="kpi-omzet">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="kpi-card glass-panel" style="background: white;">
        <div class="kpi-icon success"><i class="fa-solid fa-bag-shopping"></i></div>
        <div>
            <div class="kpi-label">Total Pesanan</div>
            <div class="kpi-value" id="kpi-orders">{{ $totalOrders }}</div>
        </div>
    </div>
    <div class="kpi-card glass-panel" style="background: white;">
        <div class="kpi-icon warning"><i class="fa-solid fa-box"></i></div>
        <div>
            <div class="kpi-label">Jumlah Produk</div>
            <div class="kpi-value" id="kpi-products">{{ $totalProducts }}</div>
        </div>
    </div>
    <div class="kpi-card glass-panel" style="background: white;">
        <div class="kpi-icon danger"><i class="fa-solid fa-ticket"></i></div>
        <div>
            <div class="kpi-label">Voucher Aktif</div>
            <div class="kpi-value" id="kpi-vouchers">{{ $activeVouchers }}</div>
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
        <h3 class="chart-title"><i class="fa-solid fa-chart-bar" style="color: hsl(var(--success));"></i> Top 5 Produk Terlaris (Qty)</h3>
        <div style="height: 250px; position: relative;">
            <canvas id="topProductsChart"></canvas>
        </div>
    </div>

    <!-- Chart 3: Order Status Flow -->
    <div class="chart-card glass-panel" style="background: white; grid-column: 1 / -1;">
        <h3 class="chart-title"><i class="fa-solid fa-filter" style="color: hsl(var(--warning));"></i> Bagan Alur Status Pesanan</h3>
        <div style="height: 220px; position: relative;">
            <canvas id="orderStatusesChart"></canvas>
        </div>
    </div>
</div>

<!-- Recent Orders Table -->
<div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 15px; margin-bottom: 20px;">
        <h2 style="font-size: 20px; font-weight: 800;"><i class="fa-solid fa-list-check"></i> Pesanan Terbaru Masuk</h2>
        <a href="{{ route('penjual.orders') }}" class="btn btn-secondary btn-sm" style="border-radius: 6px;">Lihat Semua</a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Nama Pembeli</th>
                    <th>Total Transaksi</th>
                    <th>Kurir</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th style="width: 100px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestOrders as $order)
                    <tr>
                        <td><strong style="color: hsl(var(--primary));">{{ $order->invoice_number }}</strong></td>
                        <td>{{ $order->buyer->name }}</td>
                        <td>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                        <td style="text-transform: uppercase;">{{ $order->shipping_courier }}</td>
                        <td><span class="badge badge-{{ $order->status }}">{{ $order->status }}</span></td>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td style="text-align: center;">
                            <a href="{{ route('penjual.orders.show', $order->id) }}" class="btn btn-secondary btn-sm" style="padding: 6px 12px; border-radius: 6px;">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: hsl(var(--text-secondary)); padding: 30px 10px;">Belum ada pesanan masuk ke toko Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // 1. Sales Trend Line Chart
    const trendCtx = document.getElementById('salesTrendChart').getContext('2d');
    const trendData = @json($salesTrend);
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: trendData.map(item => item.date),
            datasets: [{
                label: 'Penjualan Harian (Rp)',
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

    // 2. Top Products Bar Chart
    const topCtx = document.getElementById('topProductsChart').getContext('2d');
    const topData = @json($topProducts);
    new Chart(topCtx, {
        type: 'bar',
        data: {
            labels: topData.map(item => item.name),
            datasets: [{
                label: 'Jumlah Terjual',
                data: topData.map(item => item.total_sold),
                backgroundColor: 'hsl(142, 70%, 45%)',
                borderRadius: 6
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

    // 3. Status Doughnut Chart
    const statusCtx = document.getElementById('orderStatusesChart').getContext('2d');
    const statusData = @json($orderStatuses);
    new Chart(statusCtx, {
        type: 'bar',
        data: {
            labels: statusData.map(item => item.status.toUpperCase()),
            datasets: [{
                label: 'Jumlah Pesanan',
                data: statusData.map(item => item.count),
                backgroundColor: [
                    'rgba(245, 158, 11, 0.7)',
                    'rgba(16, 185, 129, 0.7)',
                    'rgba(59, 130, 246, 0.7)',
                    'rgba(139, 92, 246, 0.7)',
                    'rgba(16, 185, 129, 0.9)',
                    'rgba(239, 68, 68, 0.7)',
                    'rgba(239, 68, 68, 0.9)'
                ],
                borderColor: [
                    'rgb(245, 158, 11)',
                    'rgb(16, 185, 129)',
                    'rgb(59, 130, 246)',
                    'rgb(139, 92, 246)',
                    'rgb(16, 185, 129)',
                    'rgb(239, 68, 68)',
                    'rgb(239, 68, 68)'
                ],
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, grid: { color: 'rgba(0,0,0,0.05)' } },
                y: { grid: { display: false } }
            }
        }
    });

    // Realtime KPI card updates every 5 minutes (300000 ms)
    setInterval(function() {
        fetch('{{ route('penjual.kpi') }}')
            .then(response => response.json())
            .then(data => {
                document.getElementById('kpi-omzet').textContent = data.totalRevenue;
                document.getElementById('kpi-orders').textContent = data.totalOrders;
                document.getElementById('kpi-products').textContent = data.totalProducts;
                document.getElementById('kpi-vouchers').textContent = data.activeVouchers;
                
                // Visual flash to indicate update
                const kpiContainer = document.getElementById('kpi-cards-container');
                kpiContainer.style.opacity = 0.5;
                setTimeout(() => kpiContainer.style.opacity = 1, 300);
            })
            .catch(err => console.error('Gagal memuat data KPI:', err));
    }, 300000);
</script>
@endpush
