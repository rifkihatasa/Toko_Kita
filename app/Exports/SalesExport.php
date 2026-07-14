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
 * Class SalesExport
 * @package App\Exports
 *
 * Formats completed sales records for Excel sheets.
 */
class SalesExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected $storeId;
    protected $startDate;
    protected $endDate;

    public function __construct($storeId = null, $startDate = null, $endDate = null)
    {
        $this->storeId = $storeId;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $query = Order::with(['buyer', 'store'])->where('status', 'completed');
        if ($this->storeId) {
            $query->where('store_id', $this->storeId);
        }
        if ($this->startDate) {
            $query->whereDate('created_at', '>=', $this->startDate);
        }
        if ($this->endDate) {
            $query->whereDate('created_at', '<=', $this->endDate);
        }

        return $query->get()->map(function($order) {
            return [
                $order->created_at->format('Y-m-d H:i'),
                $order->invoice_number,
                $order->store->name,
                $order->buyer->name,
                $order->total_amount,
                $order->discount_amount,
                $order->shipping_cost,
                $order->grand_total
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Tanggal Transaksi',
            'Nomor Invoice',
            'Nama Toko',
            'Pembeli',
            'Subtotal Belanja',
            'Diskon Voucher',
            'Ongkos Kirim',
            'Grand Total'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'E' => '#,##0',
            'F' => '#,##0',
            'G' => '#,##0',
            'H' => '#,##0',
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
