@extends('layouts.app')

@section('title', 'Manajemen Produk - Toko Kita')

@section('content')
<!-- Breadcrumbs -->
<nav aria-label="breadcrumb" style="margin-bottom: 20px;">
    <ol style="display: flex; list-style: none; padding: 0; margin: 0; font-size: 14px; gap: 8px; color: hsl(var(--text-secondary)); align-items: center;">
        <li><a href="{{ route('penjual.dashboard') }}" style="color: hsl(var(--primary));"><i class="fa-solid fa-house"></i> Dashboard</a></li>
        <li><span style="font-size: 10px;">/</span></li>
        <li style="font-weight: 600; color: hsl(var(--text-primary));">Produk & Varian</li>
    </ol>
</nav>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px;">
    <div>
        <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 5px;"><i class="fa-solid fa-boxes-packing"></i> Manajemen Produk & Varian</h1>
        <p style="color: hsl(var(--text-secondary)); font-size: 15px;">Kelola katalog produk toko, tambahkan varian harga, serta pantau persediaan stok.</p>
    </div>
    
    <a href="{{ route('penjual.products.create') }}" class="btn btn-primary" style="border-radius: 8px;">
        <i class="fa-solid fa-plus"></i> Tambah Produk Baru
    </a>
</div>

<div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
    <!-- Search & Filter Form -->
    <form action="{{ route('penjual.products') }}" method="GET" style="display: flex; gap: 12px; margin-bottom: 25px; flex-wrap: wrap; align-items: center;">
        <!-- Search Input -->
        <div style="flex: 1; min-width: 200px;">
            <input type="text" name="search" class="form-control" placeholder="Cari nama atau SKU..." value="{{ request('search') }}" style="height: 38px;">
        </div>

        <!-- Category Filter -->
        <div style="width: 160px;">
            <select name="category_id" class="form-control" onchange="this.form.submit()" style="height: 38px; cursor: pointer;">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Stock Status Filter -->
        <div style="width: 160px;">
            <select name="stock_status" class="form-control" onchange="this.form.submit()" style="height: 38px; cursor: pointer;">
                <option value="">Semua Status Stok</option>
                <option value="low" {{ request('stock_status') === 'low' ? 'selected' : '' }}>Stok Tipis (<= Min)</option>
                <option value="out" {{ request('stock_status') === 'out' ? 'selected' : '' }}>Stok Habis (= 0)</option>
            </select>
        </div>

        <!-- Sort Column -->
        <div style="width: 160px;">
            <select name="sort_by" class="form-control" onchange="this.form.submit()" style="height: 38px; cursor: pointer;">
                <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>Urutan: Terbaru</option>
                <option value="name" {{ request('sort_by') === 'name' ? 'selected' : '' }}>Urutan: Nama</option>
                <option value="price" {{ request('sort_by') === 'price' ? 'selected' : '' }}>Urutan: Harga</option>
                <option value="stock" {{ request('sort_by') === 'stock' ? 'selected' : '' }}>Urutan: Stok</option>
            </select>
        </div>

        <!-- Sort Direction -->
        <div style="width: 120px;">
            <select name="sort_dir" class="form-control" onchange="this.form.submit()" style="height: 38px; cursor: pointer;">
                <option value="desc" {{ request('sort_dir') === 'desc' ? 'selected' : '' }}>Menurun</option>
                <option value="asc" {{ request('sort_dir') === 'asc' ? 'selected' : '' }}>Menaik</option>
            </select>
        </div>

        <!-- Submit & Reset Buttons -->
        <div style="display: flex; gap: 8px;">
            <button type="submit" class="btn btn-primary" style="height: 38px; padding: 0 15px; border-radius: 8px;">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            <a href="{{ route('penjual.products') }}" class="btn btn-secondary" style="height: 38px; display: inline-flex; align-items: center; border-radius: 8px; justify-content: center; padding: 0 15px;" title="Reset filter">
                <i class="fa-solid fa-arrow-rotate-left"></i>
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table" style="vertical-align: middle;">
            <thead>
                <tr>
                    <th style="width: 80px;">Gambar</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th>Harga Base</th>
                    <th>Diskon</th>
                    <th>Varian</th>
                    <th>Stok Total</th>
                    <th style="width: 150px; text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;" alt="{{ $product->name }}">
                            @else
                                <div style="width: 60px; height: 60px; background: hsl(var(--border)); display: flex; align-items: center; justify-content: center; font-size: 24px; color: #a1a1aa; border-radius: 8px;">
                                    <i class="fa-solid fa-image"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <strong style="font-size: 16px; color: hsl(var(--text-primary));">{{ $product->name }}</strong>
                            <div style="font-size: 11px; color: hsl(var(--text-secondary)); margin-top: 3px;">Slug: {{ $product->slug }}</div>
                        </td>
                        <td>{{ $product->category ? $product->category->name : '-' }}</td>
                        <td><strong style="color: hsl(var(--primary));">Rp {{ number_format($product->price, 0, ',', '.') }}</strong></td>
                        <td>
                            @if($product->discount > 0)
                                <span class="badge badge-pending" style="color: hsl(var(--danger)); background: rgba(239, 68, 68, 0.1);">{{ round($product->discount) }}%</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($product->variants->count() > 0)
                                <ul style="list-style: none; margin: 0; padding: 0; font-size: 13px; color: hsl(var(--text-secondary));">
                                    @foreach($product->variants as $variant)
                                        <li>• {{ $variant->name }} (stok: {{ $variant->stock }}, +Rp {{ number_format($variant->additional_price, 0, ',', '.') }})</li>
                                    @endforeach
                                </ul>
                            @else
                                <span style="font-style: italic; font-size: 13px; color: hsl(var(--text-secondary));">Tidak ada varian</span>
                            @endif
                        </td>
                        <td>
                            @if($product->variants->count() > 0)
                                <strong>{{ $product->variants->sum('stock') }}</strong> <span style="font-size: 12px; color: hsl(var(--text-secondary));">(Dari Varian)</span>
                            @else
                                <strong>{{ $product->stock }}</strong>
                            @endif
                        </td>
                        <td style="text-align: center;">
                            <div style="display: flex; gap: 8px; justify-content: center;">
                                <a href="{{ route('penjual.products.show', $product->id) }}" class="btn btn-secondary btn-sm" style="padding: 6px 12px; border-radius: 6px; background: rgba(59, 130, 246, 0.1); color: hsl(var(--primary));" title="Detail Produk">
                                    <i class="fa-solid fa-eye"></i>
                                </a>

                                <a href="{{ route('penjual.products.edit', $product->id) }}" class="btn btn-secondary btn-sm" style="padding: 6px 12px; border-radius: 6px;" title="Ubah Produk">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                
                                <form action="{{ route('penjual.products.delete', $product->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini beserta seluruh variannya?')" style="margin: 0; display: inline-flex;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" style="padding: 6px 12px; border-radius: 6px;" title="Hapus Produk">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: hsl(var(--text-secondary)); padding: 40px 10px;">
                            <i class="fa-solid fa-box-open" style="font-size: 40px; margin-bottom: 15px; display: block; opacity: 0.6;"></i>
                            Belum ada produk yang ditambahkan. Mulai tambahkan produk pertama Anda sekarang!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="display: flex; justify-content: center; margin-top: 20px;">
        {{ $products->links() }}
    </div>
</div>
@endsection
