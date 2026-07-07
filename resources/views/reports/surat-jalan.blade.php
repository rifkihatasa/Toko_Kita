<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Surat Jalan - {{ $order->invoice_number }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.4; font-size: 14px; }
        .box { max-width: 800px; margin: auto; padding: 20px; border: 1px dashed #cbd5e0; }
        .header { width: 100%; border-bottom: 2px dashed #718096; padding-bottom: 15px; margin-bottom: 20px; }
        .title { font-size: 24px; font-weight: bold; color: #2d3748; letter-spacing: 0.5px; }
        .meta-table { width: 100%; margin-bottom: 25px; }
        .meta-table td { vertical-align: top; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 35px; }
        .items-table th { background: #edf2f7; border: 1px solid #cbd5e0; padding: 10px; font-weight: bold; text-align: left; font-size: 12px; }
        .items-table td { padding: 10px; border: 1px solid #cbd5e0; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .signature-section { width: 100%; margin-top: 50px; }
        .signature-box { text-align: center; vertical-align: top; width: 33.33%; height: 100px; }
    </style>
</head>
<body>
    <div class="box">
        <table class="header">
            <tr>
                <td>
                    <div class="title">SURAT JALAN PENGIRIMAN</div>
                    <div style="font-size: 12px; color: #718096; margin-top: 4px;">Toko Asal: <strong>{{ $order->store->name }}</strong></div>
                </td>
                <td style="text-align: right; vertical-align: middle;">
                    <div class="bold">{{ $order->invoice_number }}</div>
                    <div style="font-size: 12px; color: #718096;">Tanggal Kirim: {{ date('d F Y') }}</div>
                </td>
            </tr>
        </table>

        <table class="meta-table">
            <tr>
                <td style="width: 60%;">
                    <div class="bold" style="color: #4a5568;">Alamat Penerima / Tujuan:</div>
                    <div style="margin-top: 5px; font-size: 14px; font-weight: bold;">{{ $order->buyer->name }}</div>
                    <div style="font-size: 13px; color: #4a5568; margin-top: 4px; white-space: pre-line;">{{ $order->shipping_address }}</div>
                </td>
                <td style="width: 40%; padding-left: 20px;">
                    <div class="bold" style="color: #4a5568;">Informasi Kurir:</div>
                    <table style="width: 100%; font-size: 13px; margin-top: 5px;">
                        <tr>
                            <td style="color: #718096;">Ekspedisi:</td>
                            <td class="bold">{{ strtoupper($order->shipping_courier) }}</td>
                        </tr>
                        <tr>
                            <td style="color: #718096;">No Resi:</td>
                            <td class="bold">{{ $order->shipping_receipt_number ?? 'Belum terbit' }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center">No</th>
                    <th>Nama Barang / Deskripsi Varian</th>
                    <th class="text-center" style="width: 100px;">Jumlah Qty</th>
                    <th>Catatan Pembeli</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>
                            <div class="bold">{{ $item->product->name }}</div>
                            @if($item->variant)
                                <div style="font-size: 11px; color: #4a5568; margin-top: 2px;">Varian: {{ $item->variant->name }}</div>
                            @endif
                        </td>
                        <td class="text-center bold">{{ $item->quantity }} Pcs</td>
                        <td style="font-size: 12px; color: #718096; font-style: italic;">
                            {{ $order->notes ?? '-' }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Signatures -->
        <table class="signature-section">
            <tr>
                <td class="signature-box">
                    <div>Penerima Barang,</div>
                    <div style="margin-top: 60px; border-bottom: 1px solid #718096; width: 150px; margin-left: auto; margin-right: auto;"></div>
                    <div style="font-size: 12px; color: #718096; margin-top: 5px;">(Nama & Tanda Tangan)</div>
                </td>
                <td class="signature-box">
                    <div>Jasa Kurir Pengirim,</div>
                    <div style="margin-top: 60px; border-bottom: 1px solid #718096; width: 150px; margin-left: auto; margin-right: auto;"></div>
                    <div style="font-size: 12px; color: #718096; margin-top: 5px;">(Tanda Tangan Kurir)</div>
                </td>
                <td class="signature-box">
                    <div>Penjual (Store),</div>
                    <div style="margin-top: 60px; border-bottom: 1px solid #718096; width: 150px; margin-left: auto; margin-right: auto;"></div>
                    <div style="font-size: 12px; color: #718096; margin-top: 5px;"><strong>{{ $order->store->name }}</strong></div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
