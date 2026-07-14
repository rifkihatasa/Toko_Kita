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
                    <th style="width: 10%;">ID</th>
                    <th style="width: 25%;">Nama Lengkap</th>
                    <th style="width: 25%;">Email</th>
                    <th style="width: 15%;">Telepon</th>
                    <th style="width: 25%;">Alamat</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $cust)
                    <tr>
                        <td>{{ $cust->id }}</td>
                        <td><strong>{{ $cust->name }}</strong></td>
                        <td>{{ $cust->email }}</td>
                        <td>{{ $cust->phone ?? '-' }}</td>
                        <td>{{ $cust->address ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada customer yang terdaftar.</td>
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
