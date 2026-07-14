<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.5; font-size: 12px; margin: 0; padding: 0; }
        .container { padding: 30px; }
        .header-table { width: 100%; border-bottom: 2px solid #5046e6; padding-bottom: 15px; margin-bottom: 20px; }
        .logo-area { font-size: 24px; font-weight: bold; color: #5046e6; letter-spacing: -0.5px; }
        .logo-sub { font-size: 10px; color: #64748b; margin-top: 3px; text-transform: uppercase; letter-spacing: 1px; }
        .report-title { font-size: 18px; font-weight: bold; text-align: right; color: #1e293b; text-transform: uppercase; }
        .report-meta { font-size: 11px; text-align: right; color: #64748b; margin-top: 5px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th { background: #f8fafc; border-bottom: 2px solid #e2e8f0; padding: 10px 8px; font-weight: bold; text-align: left; font-size: 11px; color: #475569; text-transform: uppercase; }
        .data-table td { padding: 10px 8px; border-bottom: 1px solid #f1f5f9; color: #334155; }
        .data-table tr:nth-child(even) td { background: #f8fafc; }
        .badge { display: inline-block; padding: 3px 6px; font-size: 9px; font-weight: bold; border-radius: 4px; }
        .badge-low { background: #fffbeb; color: #b45309; }
        .badge-ok { background: #f0fdf4; color: #15803d; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { position: fixed; bottom: 30px; left: 30px; right: 30px; font-size: 9px; color: #94a3b8; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <table class="header-table">
            <tr>
                <td>
                    <div class="logo-area">TOKO KITA</div>
                    <div class="logo-sub">Platform E-Commerce UMKM</div>
                </td>
                <td style="text-align: right; vertical-align: bottom;">
                    <div class="report-title">{{ $title }}</div>
                    <div class="report-meta">Tanggal Cetak: {{ date('d F Y H:i') }} | Diunduh Oleh: {{ auth()->user()->name }}</div>
                </td>
            </tr>
        </table>

        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">ID</th>
                    <th style="width: 25%;">Nama Produk</th>
                    <th style="width: 15%;">SKU</th>
                    <th style="width: 15%;">Kategori</th>
                    <th style="width: 15%;">Toko Penjual</th>
                    <th class="text-right" style="width: 12%;">Harga</th>
                    <th class="text-center" style="width: 13%;">Stok / Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            @if($product->variants->count() > 0)
                                <div style="font-size: 9px; color: #64748b; margin-top: 2px;">Varian: {{ $product->variants->pluck('name')->implode(', ') }}</div>
                            @endif
                        </td>
                        <td><code>{{ $product->sku }}</code></td>
                        <td>{{ $product->category ? $product->category->name : '-' }}</td>
                        <td>{{ $product->store->name }}</td>
                        <td class="text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td class="text-center">
                            @if($product->stock <= 0)
                                <span class="badge badge-low" style="background: #fef2f2; color: #991b1b;">Habis</span>
                            @elseif($product->stock <= 5)
                                <span class="badge badge-low">{{ $product->stock }} (Min)</span>
                            @else
                                <span class="badge badge-ok">{{ $product->stock }} Pcs</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data produk yang terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="footer">
            Laporan ini digenerate secara otomatis oleh Platform E-Commerce Toko Kita.
        </div>
    </div>
</body>
</html>
