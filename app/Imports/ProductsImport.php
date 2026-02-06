<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use App\Http\Controllers\ActivityLogCont;

class ProductsImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Map category name to ID if provided as name
        $kategoriId = null;
        if (isset($row['category'])) {
            // Try to find category by name first
            $category = DB::table('category')
                ->where('category', 'LIKE', $row['category'])
                ->first();
            
            if ($category) {
                $kategoriId = $category->id;
            } else {
                // If not found by name, try as ID
                $kategoriId = is_numeric($row['category']) ? (int)$row['category'] : 1;
            }
        } else {
            $kategoriId = 1; // Default category
        }

        // Insert into database using DB facade
        $id = DB::table('product')->insertGetId([
            'nama_produk' => $row['product_name'] ?? $row['nama_produk'] ?? 'Unnamed Product',
            'kategori' => $kategoriId,
            'harga' => isset($row['price']) ? (int)$row['price'] : (isset($row['harga']) ? (int)$row['harga'] : 0),
            'stok' => isset($row['stock']) ? (int)$row['stock'] : (isset($row['stok']) ? (int)$row['stok'] : 0),
            'foto' => $row['foto'] ?? null,
            'jumlah_pembelian' => 0,
            'rating' => 0,
            'created_by' => session('id'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Log the import activity
        ActivityLogCont::log('Imported Product: ' . ($row['product_name'] ?? $row['nama_produk'] ?? 'Unnamed Product'));

        return null; // We're using DB::table, so return null
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'product_name' => 'nullable|string|max:255',
            'nama_produk' => 'nullable|string|max:255',
            'category' => 'nullable',
            'price' => 'nullable|numeric|min:0',
            'harga' => 'nullable|numeric|min:0',
            'stock' => 'nullable|integer|min:0',
            'stok' => 'nullable|integer|min:0',
        ];
    }
}
