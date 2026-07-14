<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Class CustomerExport
 * @package App\Exports
 *
 * Formats buyers' profiles for Excel sheets.
 */
class CustomerExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles
{
    protected $storeId;

    public function __construct($storeId = null)
    {
        $this->storeId = $storeId;
    }

    public function collection()
    {
        $query = User::where('role', 'pembeli');
        if ($this->storeId) {
            $query->whereHas('orders', function($q) {
                $q->where('store_id', $this->storeId);
            });
        }

        return $query->get()->map(function($user) {
            return [
                $user->id,
                $user->name,
                $user->email,
                $user->phone ?? '-',
                $user->address ?? '-',
                $user->created_at->format('Y-m-d H:i')
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID Pembeli',
            'Nama Lengkap',
            'Alamat Email',
            'Nomor Telepon',
            'Alamat Rumah',
            'Tanggal Registrasi'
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
