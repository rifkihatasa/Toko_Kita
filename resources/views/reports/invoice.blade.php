<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice - {{ $order->invoice_number }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; line-height: 1.4; font-size: 14px; }
        .invoice-box { max-width: 800px; margin: auto; padding: 20px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); }
        .invoice-header { width: 100%; border-bottom: 2px solid #5046e6; padding-bottom: 20px; margin-bottom: 20px; }
        .title { font-size: 28px; font-weight: bold; color: #5046e6; }
        .meta-table { width: 100%; margin-bottom: 30px; }
        .meta-table td { vertical-align: top; }
        .items-table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
        .items-table th { background: #f8f9fc; border-bottom: 2px solid #e2e8f0; padding: 12px; font-weight: bold; text-align: left; font-size: 13px; }
        .items-table td { padding: 12px; border-bottom: 1px solid #edf2f7; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .bold { font-weight: bold; }
        .footer-note { font-size: 12px; color: #718096; text-align: center; margin-top: 50px; border-top: 1px dashed #e2e8f0; padding-top: 15px; }
    </style>
</head>
<body>
    <div class="invoice-box">
        <table class="invoice-header">
            <tr>
                <td class="title">TOKO KITA</td>
                <td class="text-right">
                    <div class="bold" style="font-size: 18px;">INVOICE PEMBELIAN</div>
                    <div style="color: #4a5568; margin-top: 5px;">{{ $order->invoice_number }}</div>
                </td>
            </tr>
        </table>

        <table class="meta-table">
            <tr>
                <td style="width: 50%;">
                    <div class="bold" style="margin-bottom: 5px; color: #5046e6;">Penerima / Pembeli:</div>
                    <div>{{ $order->buyer->name }}</div>
                    <div style="font-size: 13px; color: #4a5568; margin-top: 4px; white-space: pre-line;">{{ $order->shipping_address }}</div>
                </td>
                <td style="width: 50%;" class="text-right">
                    <div class="bold" style="margin-bottom: 5px; color: #5046e6;">Toko Pengirim:</div>
                    <div class="bold">{{ $order->store->name }}</div>
                    <div style="font-size: 13px; color: #4a5568; margin-top: 4px;">Metode Pengiriman: {{ strtoupper($order->shipping_courier) }}</div>
                    <div style="font-size: 13px; color: #4a5568;">Tanggal Pemesanan: {{ $order->created_at->format('d F Y H:i') }}</div>
                </td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Item Deskripsi</th>
                    <th class="text-center" style="width: 80px;">Kuantitas</th>
                    <th class="text-right" style="width: 130px;">Harga Satuan</th>
                    <th class="text-right" style="width: 140px;">Total Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                    <tr>
                        <td>
                            <div class="bold">{{ $item->product->name }}</div>
                            @if($item->variant)
                                <div style="font-size: 11px; color: #5046e6; margin-top: 2px;">Varian: {{ $item->variant->name }}</div>
                            @endif
                        </td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
                
                <!-- Totals -->
                <tr>
                    <td colspan="3" class="text-right bold" style="border-bottom: none; padding-top: 20px;">Subtotal Belanja:</td>
                    <td class="text-right" style="border-bottom: none; padding-top: 20px;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
                @if($order->discount_amount > 0)
                    <tr>
                        <td colspan="3" class="text-right bold" style="border-bottom: none; color: #e53e3e;">Voucher Diskon:</td>
                        <td class="text-right" style="border-bottom: none; color: #e53e3e;">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</td>
                    </tr>
                @endif
                <tr>
                    <td colspan="3" class="text-right bold" style="border-bottom: none;">Ongkos Kirim:</td>
                    <td class="text-right" style="border-bottom: none;">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                </tr>
                <tr style="font-size: 16px; font-weight: bold;">
                    <td colspan="3" class="text-right" style="padding-top: 15px; border-top: 2px solid #5046e6;">Grand Total Pembayaran:</td>
                    <td class="text-right" style="padding-top: 15px; border-top: 2px solid #5046e6; color: #5046e6;">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        @if($order->notes)
            <div style="margin-top: 20px; font-size: 13px;">
                <div class="bold" style="margin-bottom: 5px;">Catatan Pembelian:</div>
                <div style="background-color: #f7fafc; padding: 10px; border-radius: 4px; border: 1px solid #edf2f7; color: #4a5568;">
                    "{{ $order->notes }}"
                </div>
            </div>
        @endif

        <div class="footer-note">
            Terima kasih telah berbelanja di Toko Kita. Dukung UMKM Lokal Indonesia!<br>
            Cetak Invoice ini secara mandiri sebagai bukti pembelian yang sah.
        </div>
    </div>
</body>
</html>
