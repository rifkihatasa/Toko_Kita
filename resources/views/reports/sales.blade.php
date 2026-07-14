<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.5; font-size: 11px; margin: 0; padding: 0; }
        .container { padding: 30px; }
        .header-table { width: 100%; border-bottom: 2px solid #5046e6; padding-bottom: 15px; margin-bottom: 20px; }
        .logo-area { font-size: 24px; font-weight: bold; color: #5046e6; letter-spacing: -0.5px; }
        .logo-sub { font-size: 10px; color: #64748b; margin-top: 3px; text-transform: uppercase; letter-spacing: 1px; }
        .report-title { font-size: 18px; font-weight: bold; text-align: right; color: #1e293b; text-transform: uppercase; }
        .report-meta { font-size: 11px; text-align: right; color: #64748b; margin-top: 5px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        .data-table th { background: #f8fafc; border-bottom: 2px solid #e2e8f0; padding: 8px 6px; font-weight: bold; text-align: left; font-size: 10px; color: #475569; text-transform: uppercase; }
        .data-table td { padding: 8px 6px; border-bottom: 1px solid #f1f5f9; color: #334155; }
        .data-table tr:nth-child(even) td { background: #f8fafc; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer { position: fixed; bottom: 30px; left: 30px; right: 30px; font-size: 9px; color: #94a3b8; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        .summary-box { margin-top: 20px; text-align: right; }
        .summary-box table { float: right; width: 300px; border-top: 2px solid #5046e6; }
        .summary-box td { padding: 6px; font-size: 12px; }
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
                    <th style="width: 15%;">Tanggal</th>
                    <th style="width: 15%;">Invoice</th>
                    <th style="width: 20%;">Toko</th>
                    <th style="width: 15%;">Pembeli</th>
                    <th class="text-right" style="width: 11%;">Subtotal</th>
                    <th class="text-right" style="width: 11%;">Diskon</th>
                    <th class="text-right" style="width: 13%;">Grand Total</th>
                </tr>
            </thead>
            <tbody>
                @php 
                    $totalSub = 0;
                    $totalDisc = 0;
                    $totalGrand = 0;
                @endphp
                @forelse($orders as $order)
                    @php
                        $totalSub += $order->total_amount;
                        $totalDisc += $order->discount_amount;
                        $totalGrand += $order->grand_total;
                    @endphp
                    <tr>
                        <td>{{ $order->created_at->format('Y-m-d H:i') }}</td>
                        <td><strong>{{ $order->invoice_number }}</strong></td>
                        <td>{{ $order->store->name }}</td>
                        <td>{{ $order->buyer->name }}</td>
                        <td class="text-right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td class="text-right" style="color: #dc2626;">-Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</td>
                        <td class="text-right"><strong>Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada transaksi penjualan yang tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if($orders->count() > 0)
            <div class="summary-box">
                <table style="border-collapse: collapse;">
                    <tr>
                        <td><strong>Total Subtotal:</strong></td>
                        <td class="text-right">Rp {{ number_format($totalSub, 0, ',', '.') }}</td>
                    </tr>
                    <tr>
                        <td style="color: #dc2626;"><strong>Total Potongan Diskon:</strong></td>
                        <td class="text-right" style="color: #dc2626;">-Rp {{ number_format($totalDisc, 0, ',', '.') }}</td>
                    </tr>
                    <tr style="border-top: 1px solid #e2e8f0; font-size: 14px;">
                        <td><strong>Total Pendapatan Bersih:</strong></td>
                        <td class="text-right" style="color: #5046e6;"><strong>Rp {{ number_format($totalGrand, 0, ',', '.') }}</strong></td>
                    </tr>
                </table>
                <div style="clear: both;"></div>
            </div>
        @endif

        <div class="footer">
            Laporan ini digenerate secara otomatis oleh Platform E-Commerce Toko Kita.
        </div>
    </div>
</body>
</html>
