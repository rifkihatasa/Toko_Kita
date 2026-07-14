<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Class ProductExport
 * @package App\Exports
 *
 * Formats product listings for Excel sheets.
 */
class ProductExport implements FromCollection, WithHeadings, ShouldAutoSize, WithStyles, WithColumnFormatting
{
    protected $storeId;

    public function __construct($storeId = null)
    {
        $this->storeId = $storeId;
    }

    public function collection()
    {
        $query = Product::with(['store', 'category']);
        if ($this->storeId) {
            $query->where('store_id', $this->storeId);
        }

        return $query->get()->map(function($product) {
            $discountedPrice = $product->price - ($product->price * ($product->discount / 100));
            return [
                $product->id,
                $product->store->name,
                $product->category ? $product->category->name : '-',
                $product->sku,
                $product->name,
                $product->price,
                $product->discount,
                $discountedPrice,
                $product->stock
            ];
        });
    }

    public function headings(): array
    {
        return [
            'ID Produk',
            'Nama Toko',
            'Kategori',
            'SKU',
            'Nama Produk',
            'Harga Base',
            'Diskon (%)',
            'Harga Akhir',
            'Stok Terkini'
        ];
    }

    public function columnFormats(): array
    {
        return [
            'F' => '#,##0',
            'G' => '0"%"',
            'H' => '#,##0',
            'I' => '#,##0',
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
