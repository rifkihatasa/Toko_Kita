@extends('layouts.app')

@section('title', 'Tambah Produk Baru - Toko Kita')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <a href="{{ route('penjual.products') }}" style="font-weight: 700; color: hsl(var(--text-secondary)); display: inline-flex; align-items: center; gap: 8px; margin-bottom: 24px;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Produk
    </a>

    <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 25px;"><i class="fa-solid fa-plus-circle"></i> Tambah Produk Baru</h1>

    <div class="glass-panel" style="background: white; padding: 40px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
        <form action="{{ route('penjual.products.create') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="name">Nama Produk</label>
                <input type="text" name="name" id="name" class="form-control" placeholder="Masukkan nama barang" value="{{ old('name') }}" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="category_id">Kategori Produk</label>
                    <select name="category_id" id="category_id" class="form-control" required style="cursor: pointer;">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="image">Foto Produk (Format JPG/PNG, Maks 2MB)</label>
                    <input type="file" name="image" id="image" class="form-control" style="padding: 10px;">
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Lengkap Produk</label>
                <textarea name="description" id="description" class="form-control" rows="4" placeholder="Detail produk, cara pakai, ukuran, bahan, dll..." required>{{ old('description') }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 25px; margin-bottom: 25px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="price">Harga Satuan (Base Price, Rp)</label>
                    <input type="number" name="price" id="price" class="form-control" placeholder="50000" value="{{ old('price') }}" required min="0">
                </div>

                <div class="form-group" style="margin-bottom: 0;" id="base-stock-wrapper">
                    <label for="stock">Stok Awal (Default)</label>
                    <input type="number" name="stock" id="stock" class="form-control" placeholder="10" value="{{ old('stock', 0) }}" min="0">
                    <span style="font-size: 11px; color: hsl(var(--text-secondary)); display: block; margin-top: 4px;">*Akan diabaikan jika Anda menambahkan varian produk di bawah.</span>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="discount">Diskon Harga (%)</label>
                    <input type="number" name="discount" id="discount" class="form-control" placeholder="0" value="{{ old('discount', 0) }}" min="0" max="100">
                </div>
            </div>

            <!-- Dynamic Product Variants Builder -->
            <div style="margin-bottom: 30px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: hsl(var(--text-secondary)); text-transform: uppercase;">Tambahkan Varian Produk (Opsional)</h3>
                    <button type="button" class="btn btn-secondary btn-sm" id="btn-add-variant" style="border-radius: 6px;">
                        <i class="fa-solid fa-plus"></i> Tambah Varian Row
                    </button>
                </div>
                
                <p style="font-size: 13px; color: hsl(var(--text-secondary)); margin-bottom: 15px;">
                    *Gunakan varian jika produk memiliki perbedaan spesifikasi (misalnya ukuran atau warna) yang mempengaruhi penambahan harga atau pemisahan jumlah stok.
                </p>

                <div id="variants-container">
                    <!-- Variant rows will be appended here dynamically by JS -->
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 48px;">
                <i class="fa-solid fa-save"></i> Daftarkan Produk Sekarang
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let variantCount = 0;
    
    document.getElementById('btn-add-variant').addEventListener('click', function() {
        variantCount++;
        const container = document.getElementById('variants-container');
        
        // Hide base stock wrapper as variants are active
        document.getElementById('stock').value = 0;
        
        const row = document.createElement('div');
        row.className = 'variant-row';
        row.id = 'variant-row-' + variantCount;
        row.innerHTML = `
            <input type="text" name="variant_names[]" class="form-control" placeholder="Nama Varian (contoh: XL / Merah)" required style="flex: 2;">
            <input type="number" name="variant_prices[]" class="form-control" placeholder="Penambahan Harga (Rp)" value="0" min="0" required style="flex: 1.5;">
            <input type="number" name="variant_stocks[]" class="form-control" placeholder="Stok Varian" value="5" min="1" required style="flex: 1;">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeVariantRow(${variantCount})" style="padding: 10px; border-radius: var(--radius-sm);">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        `;
        
        container.appendChild(row);
    });

    function removeVariantRow(id) {
        const row = document.getElementById('variant-row-' + id);
        if (row) {
            row.remove();
        }
    }
</script>
@endpush
@endsection
