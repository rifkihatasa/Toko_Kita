@extends('layouts.app')

@section('title', $product->name . ' - Detail Produk Toko Kita')

@section('content')
<!-- Breadcrumbs -->
<nav aria-label="breadcrumb" style="margin-bottom: 20px;">
    <ol style="display: flex; list-style: none; padding: 0; margin: 0; font-size: 14px; gap: 8px; color: hsl(var(--text-secondary)); align-items: center;">
        <li><a href="{{ route('penjual.dashboard') }}" style="color: hsl(var(--primary));"><i class="fa-solid fa-house"></i> Dashboard</a></li>
        <li><span style="font-size: 10px;">/</span></li>
        <li><a href="{{ route('penjual.products') }}" style="color: hsl(var(--primary));">Produk & Varian</a></li>
        <li><span style="font-size: 10px;">/</span></li>
        <li style="font-weight: 600; color: hsl(var(--text-primary));">Detail: {{ $product->name }}</li>
    </ol>
</nav>

<div style="max-width: 1000px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; flex-wrap: wrap; gap: 15px;">
        <a href="{{ route('penjual.products') }}" style="font-weight: 700; color: hsl(var(--text-secondary)); display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar
        </a>
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('penjual.products.edit', $product->id) }}" class="btn btn-secondary" style="border-radius: 8px;">
                <i class="fa-solid fa-pen-to-square"></i> Ubah Produk
            </a>
        </div>
    </div>

    <!-- Product Profile Details Grid -->
    <div style="display: grid; grid-template-columns: 1fr; md:grid-template-columns: 300px 1fr; gap: 30px; margin-bottom: 30px;" class="responsive-grid-detail">
        <!-- Product Image -->
        <div>
            <div class="glass-panel" style="background: white; padding: 15px; border-radius: var(--radius-lg); text-align: center; border: 1px solid hsl(var(--border));">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" style="width: 100%; max-height: 250px; object-fit: cover; border-radius: var(--radius-md);" alt="{{ $product->name }}">
                @else
                    <div style="width: 100%; height: 200px; background: hsl(var(--background)); display: flex; align-items: center; justify-content: center; font-size: 64px; color: #cbd5e1; border-radius: var(--radius-md);">
                        <i class="fa-solid fa-image"></i>
                    </div>
                @endif
                <div style="margin-top: 15px;">
                    <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-danger' }}" style="padding: 6px 12px; font-size: 13px; border-radius: 20px; font-weight: 700; background: {{ $product->is_active ? 'rgba(16, 185, 129, 0.1)' : 'rgba(239, 68, 68, 0.1)' }}; color: {{ $product->is_active ? 'hsl(var(--success))' : 'hsl(var(--danger))' }};">
                        {{ $product->is_active ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Product Specs Info -->
        <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border)); display: flex; flex-direction: column; justify-content: space-between;">
            <div>
                <h1 style="font-size: 24px; font-weight: 800; margin-bottom: 10px;">{{ $product->name }}</h1>
                <div style="display: flex; gap: 15px; color: hsl(var(--text-secondary)); font-size: 14px; margin-bottom: 8px; flex-wrap: wrap; align-items: center;">
                    <span><i class="fa-solid fa-store" style="color: hsl(var(--primary));"></i> <strong>{{ $product->store->name ?? '-' }}</strong></span>
                </div>
                <div style="display: flex; gap: 15px; color: hsl(var(--text-secondary)); font-size: 14px; margin-bottom: 20px; flex-wrap: wrap;">
                    <span><strong>SKU:</strong> {{ $product->sku }}</span>
                    <span>•</span>
                    <span><strong>Kategori:</strong> {{ $product->category ? $product->category->name : '-' }}</span>
                </div>

                <div style="margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid hsl(var(--border));">
                    <h3 style="font-size: 14px; text-transform: uppercase; color: hsl(var(--text-secondary)); font-weight: 700; margin-bottom: 8px;">Deskripsi</h3>
                    <p style="white-space: pre-line; line-height: 1.6; color: hsl(var(--text-primary));">{{ $product->description ?? 'Tidak ada deskripsi.' }}</p>
                </div>
            </div>

            <!-- Financial and Stock specs -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px;">
                <div>
                    <span style="font-size: 12px; text-transform: uppercase; color: hsl(var(--text-secondary)); font-weight: 700;">Harga Jual</span>
                    <div style="font-size: 20px; font-weight: 800; color: hsl(var(--primary)); margin-top: 5px;">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                        @if($product->discount > 0)
                            <span style="font-size: 12px; color: hsl(var(--danger)); background: rgba(239, 68, 68, 0.1); padding: 2px 6px; border-radius: 4px; margin-left: 5px;">
                                -{{ round($product->discount) }}%
                            </span>
                        @endif
                    </div>
                </div>
                <div>
                    <span style="font-size: 12px; text-transform: uppercase; color: hsl(var(--text-secondary)); font-weight: 700;">Stok Gudang</span>
                    <div style="font-size: 20px; font-weight: 800; color: {{ $product->stock <= $product->min_stock ? 'hsl(var(--danger))' : 'hsl(var(--text-primary))' }}; margin-top: 5px;">
                        {{ $product->stock }} unit
                        @if($product->stock <= $product->min_stock)
                            <span style="font-size: 11px; background: rgba(239, 68, 68, 0.1); color: hsl(var(--danger)); padding: 2px 6px; border-radius: 4px; display: inline-block; margin-left: 5px;">Tipis!</span>
                        @endif
                    </div>
                </div>
                <div>
                    <span style="font-size: 12px; text-transform: uppercase; color: hsl(var(--text-secondary)); font-weight: 700;">Berat Produk</span>
                    <div style="font-size: 20px; font-weight: 800; margin-top: 5px;">{{ $product->weight }} gram</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Variants Specifications Panel -->
    <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border)); margin-bottom: 30px;">
        <h2 style="font-size: 18px; font-weight: 800; margin-bottom: 20px;"><i class="fa-solid fa-list-check"></i> Spesifikasi Varian Produk</h2>
        @if($product->variants->count() > 0)
            <div class="table-responsive">
                <table class="table" style="font-size: 15px;">
                    <thead>
                        <tr>
                            <th>Nama Varian</th>
                            <th>Penambahan Harga</th>
                            <th>Harga Jual Akhir</th>
                            <th>Stok Varian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($product->variants as $variant)
                            <tr>
                                <td><strong>{{ $variant->name }}</strong></td>
                                <td>+Rp {{ number_format($variant->additional_price, 0, ',', '.') }}</td>
                                <td><strong style="color: hsl(var(--primary));">Rp {{ number_format($product->price + $variant->additional_price, 0, ',', '.') }}</strong></td>
                                <td>{{ $variant->stock }} unit</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="color: hsl(var(--text-secondary)); font-style: italic;">Produk ini tidak memiliki varian khusus (ukuran/warna). Penjualan menggunakan data base stok tunggal.</p>
        @endif
    </div>

    <!-- Stock Mutations Log Panel (E-Inventory Audit) -->
    <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
        <h2 style="font-size: 18px; font-weight: 800; margin-bottom: 10px;"><i class="fa-solid fa-clock-rotate-left"></i> Log Mutasi Stok Terbaru</h2>
        <p style="color: hsl(var(--text-secondary)); font-size: 14px; margin-bottom: 20px;">Menampilkan 10 riwayat penyesuaian stok masuk, keluar, dan audit penyesuaian produk.</p>
        
        @if($product->stockMutations->count() > 0)
            <div class="table-responsive">
                <table class="table" style="font-size: 14px;">
                    <thead>
                        <tr>
                            <th>Waktu & Tanggal</th>
                            <th>Jenis Mutasi</th>
                            <th>Jumlah Perubahan</th>
                            <th>Keterangan Audit</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($product->stockMutations as $log)
                            <tr>
                                <td>{{ $log->created_at->format('d M Y, H:i') }} WIB</td>
                                <td>
                                    @if($log->type === 'stok_masuk')
                                        <span style="color: hsl(var(--success)); font-weight: 700; background: rgba(16, 185, 129, 0.1); padding: 4px 8px; border-radius: 6px;">Stok Masuk</span>
                                    @elseif($log->type === 'stok_keluar')
                                        <span style="color: hsl(var(--danger)); font-weight: 700; background: rgba(239, 68, 68, 0.1); padding: 4px 8px; border-radius: 6px;">Stok Keluar</span>
                                    @else
                                        <span style="color: hsl(var(--warning)); font-weight: 700; background: rgba(245, 158, 11, 0.1); padding: 4px 8px; border-radius: 6px;">Penyesuaian</span>
                                    @endif
                                </td>
                                <td>
                                    <strong style="color: {{ $log->type === 'stok_masuk' ? 'hsl(var(--success))' : ($log->type === 'stok_keluar' ? 'hsl(var(--danger))' : 'inherit') }}">
                                        {{ $log->type === 'stok_masuk' ? '+' : '-' }}{{ $log->quantity }}
                                    </strong>
                                </td>
                                <td>{{ $log->notes }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p style="color: hsl(var(--text-secondary)); font-style: italic;">Belum ada data riwayat mutasi stok tercatat untuk produk ini.</p>
        @endif
    </div>
</div>

<style>
    @media (max-width: 768px) {
        .responsive-grid-detail {
            grid-template-columns: 1fr !important;
        }
    }
</style>
@endsection
