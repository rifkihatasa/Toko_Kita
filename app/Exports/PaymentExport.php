<?php

namespace App\Exports;

use App\Models\Payment;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Class PaymentExport
 * @package App\Exports
 *
 * Formats payments and reconciliations for Excel sheets.
 */
class PaymentExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected $storeId;

    public function __construct($storeId = null)
    {
        $this->storeId = $storeId;
    }

    public function collection()
    {
        $query = Payment::with(['order', 'order.buyer', 'order.store']);
        if ($this->storeId) {
            $query->whereHas('order', function($q) {
                $q->where('store_id', $this->storeId);
            });
        }

        return $query->get()->map(function($payment) {
            return [
                $payment->id,
                $payment->order->invoice_number,
                $payment->order->store->name,
                $payment->order->buyer->name,
                $payment->payment_method,
                $payment->amount,
                strtoupper($payment->status),
                $payment->reconciled_at ? $payment->reconciled_at->format('Y-m-d H:i') : '-'
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID Transaksi',
            'Nomor Invoice',
            'Nama Toko',
            'Nama Pembeli',
            'Metode Pembayaran',
            'Jumlah Pembayaran',
            'Status',
            'Tanggal Rekonsiliasi'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => '#,##0',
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
