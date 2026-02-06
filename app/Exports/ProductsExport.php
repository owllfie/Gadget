<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class ProductsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return DB::table('product')
            ->join('category', 'category.id', '=', 'product.kategori')
            ->leftJoin('users as creator', 'product.created_by', '=', 'creator.id')
            ->whereNull('product.deleted_at')
            ->select(
                'product.id',
                'product.nama_produk',
                'category.category as category_name',
                'product.harga',
                'product.stok',
                'product.jumlah_pembelian',
                'product.rating',
                'creator.username as created_by_name',
                'product.created_at',
                'product.updated_at'
            )
            ->orderBy('product.id')
            ->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Product Name',
            'Category',
            'Price',
            'Stock',
            'Sales Count',
            'Rating',
            'Created By',
            'Created At',
            'Updated At'
        ];
    }

    /**
     * @param $product
     * @return array
     */
    public function map($product): array
    {
        return [
            $product->id,
            $product->nama_produk,
            $product->category_name,
            $product->harga,
            $product->stok,
            $product->jumlah_pembelian,
            $product->rating,
            $product->created_by_name ?? 'System',
            $product->created_at,
            $product->updated_at
        ];
    }
}
