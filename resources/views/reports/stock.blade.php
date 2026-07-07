<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Stok Produk</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.4; font-size: 13px; }
        .box { max-width: 800px; margin: auto; padding: 20px; }
        .header { width: 100%; border-bottom: 2px solid #5046e6; padding-bottom: 15px; margin-bottom: 20px; }
        .title { font-size: 24px; font-weight: bold; color: #5046e6; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 35px; }
        .items-table th { background: #f8f9fc; border: 1px solid #cbd5e0; padding: 10px; font-weight: bold; text-align: left; font-size: 12px; }
        .items-table td { padding: 10px; border: 1px solid #cbd5e0; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bold { font-weight: bold; }
        .footer-sec { margin-top: 40px; text-align: right; }
    </style>
</head>
<body>
    <div class="box">
        <table class="header">
            <tr>
                <td>
                    <div class="title">LAPORAN STOK & NILAI INVENTARIS</div>
                    <div style="font-size: 14px; color: #4a5568; margin-top: 5px;">{{ $title }}</div>
                </td>
                <td style="text-align: right; vertical-align: bottom; font-size: 12px; color: #718096;">
                    Tanggal Cetak: {{ date('d F Y') }}
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center">No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th class="text-right">Harga Base</th>
                    <th>Varian</th>
                    <th class="text-center" style="width: 80px;">Stok</th>
                    <th class="text-right" style="width: 140px;">Nilai Inventaris</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $no = 1; 
                    $grandTotalValuation = 0;
                    $totalQty = 0;
                @endphp
                @foreach($products as $p)
                    @if($p->variants->count() > 0)
                        @foreach($p->variants as $index => $v)
                            @php
                                $price = $p->price + $v->additional_price;
                                $valuation = $price * $v->stock;
                                $grandTotalValuation += $valuation;
                                $totalQty += $v->stock;
                            @endphp
                            <tr>
                                @if($index === 0)
                                    <td class="text-center" rowspan="{{ $p->variants->count() }}">{{ $no++ }}</td>
                                    <td rowspan="{{ $p->variants->count() }}"><span class="bold">{{ $p->name }}</span></td>
                                    <td rowspan="{{ $p->variants->count() }}">{{ $p->category ? $p->category->name : '-' }}</td>
                                    <td class="text-right" rowspan="{{ $p->variants->count() }}">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                                @endif
                                <td>{{ $v->name }}</td>
                                <td class="text-center bold">{{ $v->stock }}</td>
                                <td class="text-right">Rp {{ number_format($valuation, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    @else
                        @php
                            $valuation = $p->price * $p->stock;
                            $grandTotalValuation += $valuation;
                            $totalQty += $p->stock;
                        @endphp
                        <tr>
                            <td class="text-center">{{ $no++ }}</td>
                            <td><span class="bold">{{ $p->name }}</span></td>
                            <td>{{ $p->category ? $p->category->name : '-' }}</td>
                            <td class="text-right">Rp {{ number_format($p->price, 0, ',', '.') }}</td>
                            <td style="color: #718096; font-style: italic;">Default</td>
                            <td class="text-center bold">{{ $p->stock }}</td>
                            <td class="text-right">Rp {{ number_format($valuation, 0, ',', '.') }}</td>
                        </tr>
                    @endif
                @endforeach
                <!-- Valuation Summary Row -->
                <tr style="background-color: #f8f9fc; font-weight: bold; font-size: 14px;">
                    <td colspan="5" class="text-right" style="padding: 12px;">TOTAL INVENTARIS:</td>
                    <td class="text-center" style="padding: 12px; color: #5046e6;">{{ $totalQty }} Pcs</td>
                    <td class="text-right" style="padding: 12px; color: #5046e6;">Rp {{ number_format($grandTotalValuation, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="footer-sec">
            <div>Disetujui dan dikeluarkan oleh,</div>
            <div style="margin-top: 60px; font-weight: bold;">{{ auth()->user()->name }}</div>
            <div style="font-size: 12px; color: #718096; text-transform: uppercase;">{{ auth()->user()->role }} Toko Kita</div>
        </div>
    </div>
</body>
</html>
