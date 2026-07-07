@extends('layouts.app')

@section('title', 'Detail Pesanan #' . $order->invoice_number . ' - Toko Kita')

@section('content')
<div style="max-width: 1200px; margin: 40px auto; padding: 0 20px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; flex-wrap: wrap; gap: 15px;">
        <a href="{{ route('pembeli.dashboard') }}" style="font-weight: 700; color: hsl(var(--text-secondary)); display: inline-flex; align-items: center; gap: 8px;">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
        </a>
        
        <div style="display: flex; gap: 10px;">
            <a href="{{ route('report.invoice', $order->id) }}" class="btn btn-secondary btn-sm" style="border-radius: 8px;">
                <i class="fa-solid fa-file-pdf"></i> Cetak Invoice (PDF)
            </a>
        </div>
    </div>

    <!-- Order Summary Cards -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px; margin-bottom: 40px; align-items: start;">
        <!-- Left Side: Order Items and Upload Forms -->
        <div style="display: flex; flex-direction: column; gap: 30px;">
            
            <!-- Items Details Card -->
            <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 15px; margin-bottom: 20px;">
                    <h2 style="font-size: 20px; font-weight: 800;">Nomor Invoice: {{ $order->invoice_number }}</h2>
                    <span class="badge badge-{{ $order->status }}">{{ $order->status }}</span>
                </div>

                <div style="margin-bottom: 20px; font-size: 14px; color: hsl(var(--text-secondary));">
                    Toko Penjual: <span style="font-weight: 700; color: hsl(var(--text-primary));"><i class="fa-solid fa-store"></i> {{ $order->store->name }}</span>
                </div>

                <div class="table-responsive">
                    <table class="table" style="vertical-align: middle;">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th style="width: 100px; text-align: center;">Jumlah</th>
                                <th style="width: 120px; text-align: right;">Harga Satuan</th>
                                <th style="width: 120px; text-align: right;">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                <tr>
                                    <td>
                                        <div style="font-weight: 700;">{{ $item->product->name }}</div>
                                        @if($item->variant)
                                            <div style="font-size: 12px; color: hsl(var(--primary)); font-weight: 600; margin-top: 3px;">
                                                Varian: {{ $item->variant->name }}
                                            </div>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">{{ $item->quantity }}</td>
                                    <td style="text-align: right;">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td style="text-align: right;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                            <!-- Financial Totals -->
                            <tr>
                                <td colspan="3" style="text-align: right; border-bottom: none; padding: 10px 16px; font-weight: 600; color: hsl(var(--text-secondary));">Subtotal Belanja:</td>
                                <td style="text-align: right; border-bottom: none; padding: 10px 16px;">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                            @if($order->discount_amount > 0)
                                <tr>
                                    <td colspan="3" style="text-align: right; border-bottom: none; padding: 10px 16px; font-weight: 600; color: hsl(var(--danger));">Voucher Diskon:</td>
                                    <td style="text-align: right; border-bottom: none; padding: 10px 16px; color: hsl(var(--danger));">- Rp {{ number_format($order->discount_amount, 0, ',', '.') }}</td>
                                </tr>
                            @endif
                            <tr>
                                <td colspan="3" style="text-align: right; border-bottom: none; padding: 10px 16px; font-weight: 600; color: hsl(var(--text-secondary));">Ongkos Kirim ({{ strtoupper($order->shipping_courier) }}):</td>
                                <td style="text-align: right; border-bottom: none; padding: 10px 16px;">Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</td>
                            </tr>
                            <tr style="font-size: 18px; font-weight: 800;">
                                <td colspan="3" style="text-align: right; padding-top: 15px;">Total Pembayaran:</td>
                                <td style="text-align: right; padding-top: 15px; color: hsl(var(--primary));">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div style="border-top: 1px solid hsl(var(--border)); padding-top: 20px; font-size: 14px;">
                    <div style="font-weight: 700; margin-bottom: 8px;">Alamat Pengiriman:</div>
                    <div style="color: hsl(var(--text-secondary)); background: #f8f9fc; padding: 15px; border-radius: var(--radius-sm); border: 1px solid hsl(var(--border));">
                        {{ $order->shipping_address }}
                    </div>
                </div>
            </div>

            <!-- Upload Payment Form -->
            @if($order->status === 'pending')
                @if(!$order->payment)
                    <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
                        <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;">Konfirmasi Pembayaran</h3>
                        
                        <div style="background-color: rgba(245,158,11,0.1); border-left: 4px solid hsl(var(--warning)); padding: 15px; border-radius: 4px; font-size: 14px; margin-bottom: 20px;">
                            Silakan lakukan transfer ke salah satu rekening Bank kami sebesar <strong style="color: hsl(var(--primary));">Rp {{ number_format($order->grand_total, 0, ',', '.') }}</strong>, kemudian unggah bukti transfer di bawah.
                            <div style="margin-top: 10px; font-weight: 700;">
                                <i class="fa-solid fa-wallet"></i> BCA: 867-0099-231 (a.n Toko Kita Admin)<br>
                                <i class="fa-solid fa-wallet"></i> Mandiri: 142-00-11223-999 (a.n Toko Kita Admin)
                            </div>
                        </div>

                        <form action="{{ route('pembeli.payment.upload', $order->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="payment_method">Bank / Metode Transfer</label>
                                <select name="payment_method" id="payment_method" class="form-control" required style="cursor: pointer;">
                                    <option value="Transfer Bank BCA">Transfer Bank BCA</option>
                                    <option value="Transfer Bank Mandiri">Transfer Bank Mandiri</option>
                                    <option value="Transfer Bank BRI">Transfer Bank BRI</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="amount">Jumlah Transfer (Sesuai invoice)</label>
                                <input type="number" name="amount" id="amount" class="form-control" value="{{ $order->grand_total }}" required readonly>
                            </div>

                            <div class="form-group">
                                <label for="payment_proof">Foto Bukti Transfer (Format JPG/PNG, Maks. 2MB)</label>
                                <input type="file" name="payment_proof" id="payment_proof" class="form-control" required style="padding: 10px;">
                            </div>

                            <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; height: 48px;">
                                <i class="fa-solid fa-upload"></i> Unggah Bukti Pembayaran
                            </button>
                        </form>
                    </div>
                @else
                    <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); text-align: center; border: 1px solid hsl(var(--border));">
                        <i class="fa-solid fa-hourglass-half" style="font-size: 44px; color: hsl(var(--warning)); margin-bottom: 15px; display: block;"></i>
                        <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 8px;">Bukti Pembayaran Sedang Diulas</h3>
                        <p style="color: hsl(var(--text-secondary)); font-size: 14px;">Terima kasih! Kami telah menerima unggahan bukti transfer Anda ({{ $order->payment->payment_method }} - Rp {{ number_format($order->payment->amount, 0, ',', '.') }}). Tim kami akan segera meninjau dan memperbarui status pesanan Anda.</p>
                    </div>
                @endif
            @endif

            <!-- Confirm Receipt Button -->
            @if($order->status === 'shipping')
                <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); text-align: center; border: 1px solid hsl(var(--border));">
                    <i class="fa-solid fa-truck-ramp-box" style="font-size: 44px; color: hsl(var(--primary)); margin-bottom: 15px; display: block;"></i>
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 8px;">Pesanan Anda Sedang Dikirim</h3>
                    <p style="color: hsl(var(--text-secondary)); font-size: 14px; margin-bottom: 20px;">Nomor Resi Pengiriman: <strong>{{ $order->shipping_receipt_number }}</strong>. Jika Anda sudah menerima barang dan isinya sesuai, klik tombol konfirmasi di bawah ini.</p>
                    
                    <form action="{{ route('pembeli.order.complete', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success" style="width: 100%; justify-content: center; height: 48px;">
                            <i class="fa-solid fa-circle-check"></i> Konfirmasi Pesanan Diterima
                        </button>
                    </form>
                </div>
            @endif

            <!-- Give Review & Returns Forms -->
            @if($order->status === 'completed')
                <!-- Review Form -->
                <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
                    <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;"><i class="fa-solid fa-pen-nib"></i> Berikan Ulasan Produk</h3>
                    
                    @foreach($order->items as $item)
                        @if($item->review)
                            <div style="background: #f8f9fc; padding: 15px; border-radius: var(--radius-sm); border: 1px solid hsl(var(--border)); font-size: 14px; margin-bottom: 15px;">
                                <strong>{{ $item->product->name }}:</strong> Anda memberikan rating {{ $item->review->rating }} <i class="fa-solid fa-star" style="color: hsl(var(--warning));"></i>
                                <div style="color: hsl(var(--text-secondary)); font-style: italic; margin-top: 5px;">"{{ $item->review->comment }}"</div>
                            </div>
                        @else
                            <form action="{{ route('pembeli.review.submit') }}" method="POST" style="border: 1px solid hsl(var(--border)); padding: 20px; border-radius: var(--radius-sm); margin-bottom: 20px;">
                                @csrf
                                <input type="hidden" name="order_item_id" value="{{ $item->id }}">
                                <div style="font-weight: 700; font-size: 15px; margin-bottom: 10px;">{{ $item->product->name }}</div>
                                
                                <div class="form-group" style="margin-bottom: 15px;">
                                    <label for="rating-{{ $item->id }}" style="font-size: 13px;">Rating Bintang</label>
                                    <select name="rating" id="rating-{{ $item->id }}" class="form-control" required style="width: 150px; cursor: pointer; padding: 8px;">
                                        <option value="5">5 Bintang (Puas Sekali)</option>
                                        <option value="4">4 Bintang (Puas)</option>
                                        <option value="3">3 Bintang (Cukup)</option>
                                        <option value="2">2 Bintang (Kurang Puas)</option>
                                        <option value="1">1 Bintang (Sangat Buruk)</option>
                                    </select>
                                </div>
                                <div class="form-group" style="margin-bottom: 15px;">
                                    <label for="comment-{{ $item->id }}" style="font-size: 13px;">Ulasan Kertas</label>
                                    <input type="text" name="comment" id="comment-{{ $item->id }}" class="form-control" placeholder="Tulis masukan tentang produk ini..." required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-paper-plane"></i> Kirim Ulasan</button>
                            </form>
                        @endif
                    @endforeach
                </div>

                <!-- Return Form -->
                @if(!$order->orderReturn)
                    <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
                        <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 20px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;"><i class="fa-solid fa-rotate-left"></i> Pengajuan Pengembalian Barang (Retur)</h3>
                        
                        <form action="{{ route('pembeli.order.return', $order->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label for="reason">Alasan Retur / Kerusakan Barang</label>
                                <textarea name="reason" id="reason" class="form-control" placeholder="Jelaskan secara detail alasan pengembalian barang" rows="3" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="photo">Unggah Foto Bukti Cacat / Kerusakan (Maks 2MB)</label>
                                <input type="file" name="photo" id="photo" class="form-control" style="padding: 10px;">
                            </div>

                            <button type="submit" class="btn btn-danger" style="width: 100%; justify-content: center; height: 44px;">
                                <i class="fa-solid fa-truck-arrow-right"></i> Kirim Pengajuan Retur
                            </button>
                        </form>
                    </div>
                @else
                    <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
                        <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 15px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;"><i class="fa-solid fa-rotate-left"></i> Status Retur Pesanan</h3>
                        <div style="font-size: 14px; margin-bottom: 10px;">
                            Alasan Diajukan: <strong style="color: hsl(var(--text-primary));">"{{ $order->orderReturn->reason }}"</strong>
                        </div>
                        <div style="font-size: 14px;">
                            Status Pengajuan: 
                            <span class="badge badge-{{ $order->orderReturn->status === 'approved' ? 'completed' : ($order->orderReturn->status === 'rejected' ? 'cancelled' : 'pending') }}">
                                {{ $order->orderReturn->status }}
                            </span>
                        </div>
                        @if($order->orderReturn->admin_notes)
                            <div style="margin-top: 10px; font-size: 14px; background: #f8f9fc; padding: 10px; border-radius: 4px; border: 1px solid hsl(var(--border));">
                                Catatan Penjual: <strong>"{{ $order->orderReturn->admin_notes }}"</strong>
                            </div>
                        @endif
                    </div>
                @endif
            @endif

        </div>

        <!-- Right Side: Order Tracking Timeline -->
        <div class="glass-panel" style="background: white; padding: 30px; border-radius: var(--radius-lg); border: 1px solid hsl(var(--border));">
            <h3 style="font-size: 18px; font-weight: 800; margin-bottom: 25px; border-bottom: 1px solid hsl(var(--border)); padding-bottom: 10px;"><i class="fa-solid fa-map-location-dot"></i> Lacak Pengiriman</h3>
            
            <ul class="timeline">
                @forelse($order->trackings as $tracking)
                    <li class="timeline-item">
                        <div class="timeline-time">{{ $tracking->created_at->format('d M Y H:i') }}</div>
                        <div class="timeline-title" style="text-transform: uppercase;">{{ $tracking->status }}</div>
                        <div class="timeline-desc">{{ $tracking->notes }}</div>
                    </li>
                @empty
                    <li style="color: hsl(var(--text-secondary)); font-size: 14px; text-align: center;">Belum ada data pelacakan pengiriman.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection
