@extends('layouts.app')

@section('title', 'Ubah Produk - Toko Kita')

@section('content')
<div style="max-width: 800px; margin: 0 auto;">
    <a href="{{ route('penjual.products') }}" style="font-weight: 700; color: hsl(var(--text-secondary)); display: inline-flex; align-items: center; gap: 8px; margin-bottom: 24px;">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Produk
    </a>

    <h1 style="font-size: 28px; font-weight: 800; margin-bottom: 25px;"><i class="fa-solid fa-pen-to-square"></i> Ubah Data Produk</h1>

    <div class="glass-panel" style="background: white; padding: 40px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
        <form action="{{ route('penjual.products.edit', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="form-group">
                <label for="name">Nama Produk</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label for="category_id">Kategori Produk</label>
                    <select name="category_id" id="category_id" class="form-control" required style="cursor: pointer;">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="image">Ubah Foto Produk (Biarkan kosong jika tetap)</label>
                    <input type="file" name="image" id="image" class="form-control" style="padding: 10px;">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" style="width: 80px; height: 60px; object-fit: cover; border-radius: 8px; margin-top: 10px;" alt="{{ $product->name }}">
                    @endif
                </div>
            </div>

            <div class="form-group">
                <label for="description">Deskripsi Lengkap Produk</label>
                <textarea name="description" id="description" class="form-control" rows="4" required>{{ old('description', $product->description) }}</textarea>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 25px; margin-bottom: 25px;">
                <div class="form-group" style="margin-bottom: 0;">
                    <label for="price">Harga Satuan (Base Price, Rp)</label>
                    <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $product->price) }}" required min="0">
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="stock">Stok Awal (Default)</label>
                    <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $product->stock) }}" min="0">
                    <span style="font-size: 11px; color: hsl(var(--text-secondary)); display: block; margin-top: 4px;">*Akan diabaikan jika ada varian aktif di bawah.</span>
                </div>

                <div class="form-group" style="margin-bottom: 0;">
                    <label for="discount">Diskon Harga (%)</label>
                    <input type="number" name="discount" id="discount" class="form-control" value="{{ old('discount', $product->discount) }}" min="0" max="100">
                </div>
            </div>

            <!-- Existing Varian List & Edit -->
            @if($product->variants->count() > 0)
                <div style="margin-bottom: 30px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 20px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: hsl(var(--text-secondary)); text-transform: uppercase; margin-bottom: 15px;">Edit Varian Aktif</h3>
                    
                    @foreach($product->variants as $variant)
                        <div class="variant-row" style="margin-bottom: 15px;">
                            <input type="hidden" name="variant_ids[]" value="{{ $variant->id }}">
                            <input type="text" name="variant_names[]" class="form-control" value="{{ $variant->name }}" placeholder="Nama Varian" required style="flex: 2;">
                            <input type="number" name="variant_prices[]" class="form-control" value="{{ $variant->additional_price }}" placeholder="Harga Tambahan" required style="flex: 1.5;">
                            <input type="number" name="variant_stocks[]" class="form-control" value="{{ $variant->stock }}" placeholder="Stok Varian" required style="flex: 1;">
                            
                            <button type="submit" form="delete-variant-{{ $variant->id }}" class="btn btn-danger btn-sm" style="padding: 10px; border-radius: var(--radius-sm);" title="Hapus Varian Permanen">
                                <i class="fa-solid fa-trash-can"></i>
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- Dynamic New Variants Builder -->
            <div style="margin-bottom: 30px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3 style="font-size: 16px; font-weight: 700; color: hsl(var(--text-secondary)); text-transform: uppercase;">Tambahkan Varian Baru</h3>
                    <button type="button" class="btn btn-secondary btn-sm" id="btn-add-variant" style="border-radius: 6px;">
                        <i class="fa-solid fa-plus"></i> Tambah Baris Varian
                    </button>
                </div>

                <div id="variants-container">
                    <!-- New variants inputs will be appended here dynamically by JS -->
                </div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 48px;">
                <i class="fa-solid fa-circle-check"></i> Simpan Perubahan Produk
            </button>
        </form>

        @if($product->variants->count() > 0)
            @foreach($product->variants as $variant)
                <form id="delete-variant-{{ $variant->id }}" action="{{ route('penjual.variant.delete', $variant->id) }}" method="POST" style="display: none;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus varian ini?')">
                    @csrf
                    @method('DELETE')
                </form>
            @endforeach
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    let variantCount = 0;
    
    document.getElementById('btn-add-variant').addEventListener('click', function() {
        variantCount++;
        const container = document.getElementById('variants-container');
        
        // Ensure base stock value is not interfering
        document.getElementById('stock').value = 0;
        
        const row = document.createElement('div');
        row.className = 'variant-row';
        row.id = 'variant-row-' + variantCount;
        row.innerHTML = `
            <input type="text" name="new_variant_names[]" class="form-control" placeholder="Nama Varian (contoh: Putih)" required style="flex: 2;">
            <input type="number" name="new_variant_prices[]" class="form-control" placeholder="Tambahan Harga (Rp)" value="0" min="0" required style="flex: 1.5;">
            <input type="number" name="new_variant_stocks[]" class="form-control" placeholder="Stok Varian" value="5" min="1" required style="flex: 1;">
            <button type="button" class="btn btn-danger btn-sm" onclick="removeVariantRow(${variantCount})" style="padding: 10px; border-radius: var(--radius-sm);">
                <i class="fa-solid fa-times"></i>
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
