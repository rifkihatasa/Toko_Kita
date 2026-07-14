<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Class OrderExport
 * @package App\Exports
 *
 * Formats orders data for Excel sheets.
 */
class OrderExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected $storeId;

    public function __construct($storeId = null)
    {
        $this->storeId = $storeId;
    }

    public function collection()
    {
        $query = Order::with(['buyer', 'store']);
        if ($this->storeId) {
            $query->where('store_id', $this->storeId);
        }

        return $query->get()->map(function($order) {
            return [
                $order->invoice_number,
                $order->store->name,
                $order->buyer->name,
                $order->total_amount,
                $order->discount_amount,
                $order->shipping_cost,
                $order->grand_total,
                strtoupper($order->status),
                $order->created_at->format('Y-m-d H:i')
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Nomor Invoice',
            'Nama Toko',
            'Nama Pembeli',
            'Subtotal Belanja',
            'Diskon Voucher',
            'Ongkos Kirim',
            'Grand Total',
            'Status Pesanan',
            'Tanggal Pemesanan'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'D' => '#,##0',
            'E' => '#,##0',
            'F' => '#,##0',
            'G' => '#,##0',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '5046E6']
                ]
            ],
        ];
    }
}
