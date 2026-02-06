<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projek;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProductsExport;
use App\Imports\ProductsImport;
use Illuminate\Support\Facades\Http;

class ProductCont extends Controller
{
    public function produk(Request $request)
    {
        $model = new Projek();
        $isi = $model->join(
            'product',
            'category',
            ['category.id', 'product.kategori'],
            ['product.*', 'category.category']
        );
        echo view('main.header');
        echo view('main.menu');
        echo view('product.produk', compact('isi'));
        echo view('main.footer');
    }
    public function getProduct(Request $request)
    {
        if(session('id') > 0 && in_array('Product', session('permissions', []))){
        $model = new Projek();
        $search = $request->input('search');
        $sort = $request->input('sort', 'desc');
        $category = $request->input('category');

        $query = DB::table('product')
            ->join('category', 'category.id', '=', 'product.kategori')
            ->select('product.*', 'category.category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('product.nama_produk', 'like', "%$search%")
                    ->orWhere('category.category', 'like', "%$search%");
            });
        }

        if ($category) {
            $query->where('product.kategori', $category);
        }

        if ($sort === 'rating') {
            $query->orderBy('product.rating', 'desc');
        } elseif ($sort === 'category_name') {
            $query->orderBy('category.category', 'asc');
        } else {
            $query->orderBy('product.created_at', $sort);
        }

        $produk = $query->get();

        $userId = session('id');
        if ($userId) {
            foreach ($produk as $p) {
                $p->can_rate = DB::table('pesanan')
                    ->join('transaksi', 'pesanan.id', '=', 'transaksi.id_pesanan')
                    ->join('detail_pesanan', 'transaksi.id', '=', 'detail_pesanan.id_transaksi')
                    ->join('customer', 'pesanan.customer', '=', 'customer.id')
                    ->where('customer.id_user', $userId)
                    ->where('detail_pesanan.id_produk', $p->id)
                    ->where('pesanan.status', 'Selesai')
                    ->exists();

                $p->already_rated = DB::table('review')
                    ->where('id_produk', $p->id)
                    ->where('id_user', $userId)
                    ->exists();
            }
        }

        return response()->json($produk);
    }else{
        return redirect('/home');
    }
    }

    public function storeReview(Request $request)
    {
        try {
            $userId = session('id');
            $idProduk = $request->input('id_produk');

            if (!$userId) {
                 return response()->json(['message' => 'Please login first'], 401);
            }

            $request->validate([
                'id_produk' => 'required',
                'rating' => 'required|numeric|min:0|max:5',
            ]);

            $sudahBeli = DB::table('pesanan')
                ->join('transaksi', 'pesanan.id', '=', 'transaksi.id_pesanan')
                ->join('detail_pesanan', 'transaksi.id', '=', 'detail_pesanan.id_transaksi')
                ->join('customer', 'pesanan.customer', '=', 'customer.id')
                ->where('customer.id_user', $userId)
                ->where('detail_pesanan.id_produk', $idProduk)
                ->where('pesanan.status', 'Selesai')
                ->exists();

            if (!$sudahBeli) {
                return response()->json([
                    'message' => 'Anda hanya dapat memberi rating pada produk yang telah diterima (Selesai).'
                ], 403);
            }

            $sudahRate = DB::table('review')
                ->where('id_produk', $idProduk)
                ->where('id_user', $userId)
                ->exists();

            if ($sudahRate) {
                return response()->json([
                    'message' => 'Anda sudah memberikan rating untuk produk ini.'
                ], 400);
            }

            DB::table('review')->insert([
                'id_produk' => $request->id_produk,
                'id_user' => $userId,
                'rating' => $request->rating,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $avg = DB::table('review')
                ->where('id_produk', $request->id_produk)
                ->avg('rating');

            DB::table('product')
                ->where('id', $request->id_produk)
                ->update(['rating' => $avg]);

            ActivityLogCont::log('Rated Product ID: ' . $request->id_produk . ' with ' . $request->rating . ' stars');

            return response()->json(['message' => 'Rating berhasil ditambah!']);
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
    public function insert(Request $request)
    {
        if (session('id') > 0) {
            if (session('role') == '3' || session('role') == '5') {
                $request->validate([
                    'nama_produk' => 'required|string|max:255',
                    'kategori' => 'required|string',
                    'harga' => 'required|numeric',
                    'foto' => 'nullable|string',
                ]);

                $path = null;
                if ($request->filled('foto')) {
                    $imageData = $request->input('foto');
                    if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                        $imageData = substr($imageData, strpos($imageData, ',') + 1);
                        $imageData = base64_decode($imageData);

                        if ($imageData === false) {
                            return response()->json(['message' => 'Gagal mendecode gambar base64'], 400);
                        }

                        $fileName = 'covers/' . uniqid() . '.jpg';

                        try {
                            \Storage::disk('public')->put($fileName, $imageData);
                            $path = $fileName;
                        } catch (\Exception $e) {
                            \Log::error('Upload gagal: ' . $e->getMessage());
                            return response()->json(['message' => 'Gagal menyimpan gambar ke storage'], 500);
                        }
                    } else {
                        return response()->json(['message' => 'Format gambar tidak valid'], 400);
                    }
                }
                $data = array(
                    'nama_produk' => $request->input('nama_produk'),
                    'foto' => $path,
                    'kategori' => $request->input('kategori'),
                    'harga' => $request->input('harga') - 1,
                    'stok' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                    'created_by' => session('id'),
                    'jumlah_pembelian' => 0,
                    'rating' => 0
                );
                $model = new Projek();
                $model->tambah('product', $data);
                ActivityLogCont::log('Inserted Product: ' . $request->input('nama_produk'));
                return response()->json([
                    'message' => 'Produk berhasil ditambahkan',
                    'data' => $data
                ], 201);
            } else {
                return redirect('/produk')->with('error', 'you dont have permission');
            }
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }
    public function update($id)
    {
        if (session('id') > 0) {
            if (in_array(session('role'), ['2', '3', '5'])) {
                $model = new Projek();
                $produk = $model->show('product', ['id' => $id]);
                return response()->json($produk);
            } else {
                return redirect('/produk')->with('error', 'you dont have permission');
            }
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }

    public function updatedata(Request $request, $id)
    {
        if (session('id') > 0) {
            $role = session('role');
            if (in_array($role, ['2', '3', '5'])) {
                $where = ['id' => $id];
                $model = new Projek();

                if ($role == '2') {
                    $data = [
                        'stok' => $request->input('stok')
                    ];
                } else {
                    $dataLama = $model->show('product', $where);
                    $data = array(
                        'nama_produk' => $request->input('nama_produk'),
                        'kategori' => $request->input('kategori'),
                        'harga' => $request->input('harga'),
                        'stok' => $request->input('stok'),
                        'updated_at' => now()
                    );
                    if ($request->filled('foto')) {
                        $imageData = $request->input('foto');
                        if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $type)) {
                            $imageData = substr($imageData, strpos($imageData, ',') + 1);
                            $imageData = base64_decode($imageData);

                            if ($imageData === false) {
                                return response()->json(['message' => 'Gagal mendecode gambar base64'], 400);
                            }

                            $fileName = 'covers/' . uniqid() . '.jpg';

                            try {
                                \Storage::disk('public')->put($fileName, $imageData);
                                $data['foto'] = $fileName;
                            } catch (\Exception $e) {
                                \Log::error('Upload gagal: ' . $e->getMessage());
                                return response()->json(['message' => 'Gagal menyimpan gambar ke storage'], 500);
                            }
                        } else {
                            // Fallback if it's not base64 but somehow passed as string (unlikely but safe)
                            // Or if checking for file upload via hasFile (which handles the old way if needed, though filled('foto') usually gets string input)
                            // If it was a file upload, it would be caught by hasFile check usually. 
                            // However, we are changing the frontend to send base64 string in 'foto' field.
                        }
                    } elseif ($request->hasFile('foto')) {
                        $data['foto'] = $request->file('foto')->store('covers', 'public');
                    } else {
                        if (is_object($dataLama)) {
                            $data['foto'] = $dataLama->foto ?? null;
                        } elseif (is_array($dataLama)) {
                            $data['foto'] = $dataLama['foto'] ?? null;
                        } else {
                            $data['foto'] = null;
                        }
                    }
                }

                // Save current state to history before update
                $currentProduct = DB::table('product')->where('id', $id)->first();
                if ($currentProduct) {
                    DB::table('product_history')->insert([
                        'id_produk' => $currentProduct->id,
                        'nama_produk' => $currentProduct->nama_produk,
                        'kategori' => $currentProduct->kategori,
                        'harga' => $currentProduct->harga,
                        'stok' => $currentProduct->stok,
                        'foto' => $currentProduct->foto,
                        'rating' => $currentProduct->rating,
                        'updated_by' => session('id'),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }

                $model->edit('product', $data, $where);
                ActivityLogCont::log('Updated Product ID: ' . $id);
                
                // Discord Notification
                if (is_object($dataLama)) {
                    $prodName = $dataLama->nama_produk;
                } elseif (is_array($dataLama)) {
                    $prodName = $dataLama['nama_produk'];
                } else {
                    $prodName = 'Product ID ' . $id;
                }
                $this->sendDiscordNotification("Product **{$prodName}** has been updated by **" . session('username') . "**.");

                return response()->json(['message' => 'Produk berhasil diupdate']);
            } else {
                return redirect('/produk')->with('error', 'you dont have permission');
            }
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }
    public function deleteproduct(Request $request, $id)
    {
        if (session('id') > 0) {
            if (session('role') == '3' || session('role') == '5') {
                DB::table('product')
                    ->where('id', $id)
                    ->update([
                        'deleted_at' => now(),
                        'deleted_by' => session('id')
                    ]);
                ActivityLogCont::log('Soft Deleted Product ID: ' . $id);

                // Discord Notification
                $delProd = DB::table('product')->where('id', $id)->first();
                $prodName = $delProd ? $delProd->nama_produk : 'Product ID ' . $id;
                $this->sendDiscordNotification("Product **{$prodName}** has been deleted by **" . session('username') . "**.");

                return response()->json(['message' => 'Produk berhasil dihapus']);
            } else {
                return redirect('/produk')->with('error', 'you dont have permission');
            }
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }

    public function getProductHistory($id)
    {
        if (session('id') > 0 && session('role') == '5') {
            $history = DB::table('product_history')
                ->join('category', 'category.id', '=', 'product_history.kategori') // assuming stored category is ID
                ->leftJoin('users', 'product_history.updated_by', '=', 'users.id')
                ->where('product_history.id_produk', $id)
                ->select('product_history.*', 'category.category', 'users.username as updated_by_name')
                ->orderBy('product_history.created_at', 'desc')
                ->get();

            return response()->json($history);
        } else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }

    public function revertProduct($historyId)
    {
        if (session('id') > 0 && session('role') == '5') {
            $history = DB::table('product_history')->where('id', $historyId)->first();

            if (!$history) {
                return response()->json(['message' => 'History record not found'], 404);
            }

            $currentProduct = DB::table('product')->where('id', $history->id_produk)->first();
            if ($currentProduct) {
                DB::table('product_history')->insert([
                    'id_produk' => $currentProduct->id,
                    'nama_produk' => $currentProduct->nama_produk,
                    'kategori' => $currentProduct->kategori,
                    'harga' => $currentProduct->harga,
                    'stok' => $currentProduct->stok,
                    'foto' => $currentProduct->foto,
                    'rating' => $currentProduct->rating,
                    'updated_by' => session('id'),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            }

            DB::table('product')->where('id', $history->id_produk)->update([
                'nama_produk' => $history->nama_produk,
                'kategori' => $history->kategori,
                'harga' => $history->harga,
                'stok' => $history->stok,
                'foto' => $history->foto,
                'rating' => $history->rating,
                'updated_at' => now()
            ]);
            
            ActivityLogCont::log('Reverted Product ID: ' . $history->id_produk . ' to history ID: ' . $historyId);

            return response()->json(['message' => 'Produk berhasil direvert']);
        } else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }

    public function getDeletedProducts()
    {
        if (session('id') > 0 && session('role') == '5') {
            $deletedProducts = DB::table('product')
                ->join('category', 'category.id', '=', 'product.kategori')
                ->leftJoin('users as deleter', 'product.deleted_by', '=', 'deleter.id')
                ->whereNotNull('product.deleted_at')
                ->select('product.*', 'category.category', 'deleter.username as deleted_by_name')
                ->orderBy('product.deleted_at', 'desc')
                ->get();
            
            return response()->json($deletedProducts);
        } else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }

    public function restoreProduct($id)
    {
        try {
            if (session('id') > 0 && session('role') == '5') {
                DB::table('product')
                    ->where('id', $id)
                    ->update([
                        'deleted_at' => null,
                        'deleted_by' => null
                    ]);
                ActivityLogCont::log('Restored Product ID: ' . $id);
                return response()->json(['message' => 'Produk berhasil dipulihkan']);
            } else {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
        } catch (\Exception $e) {
            return response()->json(['message' => 'Error restoring product: ' . $e->getMessage()], 500);
        }
    }

    public function permanentDelete($id)
    {
        if (session('id') > 0 && session('role') == '5') {
            $model = new Projek();
            $prod = DB::table('product')->where('id', $id)->first();
            $model->hapus('product', ['id' => $id]);
            ActivityLogCont::log('Permanently Deleted Product ID: ' . $id);

            // Discord Notification
            $prodName = $prod ? $prod->nama_produk : 'Product ID ' . $id;
            $this->sendDiscordNotification("Product **{$prodName}** has been permanently deleted by **" . session('username') . "**.");

            return response()->json(['message' => 'Produk berhasil dihapus permanen']);
        } else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
    }
    public function confirm(Request $request, $id)
    {
        if (session('id') > 0) {
            if (session('role') == '3' || session('role') == '5') {
                $model = new Projek();
                $where = array('id' => $id);
                $product = $model->show('product', $where);
                $stokTrigger = $product->stok - $request->input('jumlah');
                if ($stokTrigger < 0) {
                    return back()->with('error', 'Stok tidak mencukupi')->withInput();
                }
                $jumlahpembelian = $product->jumlah_pembelian + $request->input('jumlah');
                DB::table('pesanan')->where('id', $request->id)->update([
                    'status' => 'Dikirim',
                ]);

                $model->edit('product', ['stok' => $stokTrigger, 'jumlah_pembelian' => $jumlahpembelian], ['id' => $product->id]);
                ActivityLogCont::log('Confirmed Order ID: ' . $id);
                return redirect('/home')->with('success', 'Terimakasih telah berbelanja ditoko kami');
            } else {
                return redirect('/produk')->with('error', 'you dont have permission');
            }
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }
    public function cart()
    {
        if (session('id') > 0) {
            if (!in_array(session('role'), ['1', '5'])) {
                return redirect('/home')->with('error', 'Cart is only accessible to customers and admins');
            }
            $id_user = session('id');

            $cart = DB::table('cart')
                ->leftJoin('product', 'cart.id_produk', '=', 'product.id')
                ->leftJoin('users', 'cart.id_user', '=', 'users.id')
                ->select(
                    'cart.*',
                    'product.nama_produk',
                    'product.harga',
                    'product.foto',
                    'users.username',
                    DB::raw('cart.jumlah * product.harga as subtotal')
                )
                ->where('cart.id_user', $id_user)
                ->get();

            $total = $cart->sum(function ($item) {
                return $item->jumlah * $item->harga;
            });
            echo view('main.header');
            echo view('main.menu');
            echo view('product.cart', compact('cart', 'total'));
            echo view('main.footer');
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }
    public function addcart(Request $request)
    {
        if (session('id') > 0) {
            if (!in_array(session('role'), ['1', '5'])) {
                return redirect('/home')->with('error', 'Cart is only accessible to customers and admins');
            }
            $id_user = session('id');
            $id_produk = $request->input('id_produk');
            $jumlah = $request->input('jumlah', 1);

            $produk = DB::table('product')->where('id', $id_produk)->first();

            $subtotal = $produk->harga * $jumlah;

            $cek = DB::table('cart')->where('id_user', $id_user)->where('id_produk', $id_produk)->first();

            if ($cek) {
                DB::table('cart')
                    ->where('id_user', $id_user)
                    ->where('id_produk', $id_produk)
                    ->update(['jumlah' => $cek->jumlah + $jumlah, 'subtotal' => $subtotal]);
            } else {
                DB::table('cart')->insert([
                    'id_user' => $id_user,
                    'id_produk' => $id_produk,
                    'jumlah' => $jumlah,
                    'subtotal' => $produk->harga * $jumlah
                ]);
            }

            return redirect('/cart');
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }

    public function updatecart(Request $request)
    {
        if (session('id') > 0) {
            if (!in_array(session('role'), ['1', '5'])) {
                return redirect('/home')->with('error', 'Cart is only accessible to customers and admins');
            }
            $id = $request->input('id');
            $action = $request->input('action');

            $cart = DB::table('cart')->where('id', $id)->first();
            if (!$cart) {
                return redirect('/cart')->with('error', 'Item tidak ditemukan.');
            }

            $produk = DB::table('product')->where('id', $cart->id_produk)->first();
            if (!$produk) {
                return redirect('/cart')->with('error', 'Produk tidak ditemukan.');
            }

            $jumlah = $cart->jumlah;
            if ($action === 'plus') {
                $jumlah++;
            } elseif ($action === 'minus' && $jumlah > 1) {
                $jumlah--;
            }

            $subtotal = $produk->harga * $jumlah;

            DB::table('cart')->where('id', $id)->update([
                'jumlah' => $jumlah,
                'subtotal' => $subtotal
            ]);

            return back();
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }

    public function deletecart($id)
    {
        if (session('id') > 0) {
            if (!in_array(session('role'), ['1', '5'])) {
                return redirect('/home')->with('error', 'Cart is only accessible to customers and admins');
            }
            $where = array('id' => $id);
            $model = new Projek();
            $model->hapus('cart', $where);
            return redirect('/cart');
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }

    public function exportProducts()
    {
        if (session('id') > 0 && in_array('Export Import Product', session('permissions', []))) {
            ActivityLogCont::log('Exported Products to Excel');
            return Excel::download(new ProductsExport, 'products_' . date('Y-m-d_His') . '.xlsx');
        } else {
            return redirect('/produk')->with('error', 'Unauthorized access');
        }
    }

    public function importProducts(Request $request)
    {
        if (session('id') > 0 && in_array('Export Import Product', session('permissions', []))) {
            $request->validate([
                'file' => 'required|mimes:xlsx,xls,csv|max:2048',
            ]);

            try {
                Excel::import(new ProductsImport, $request->file('file'));
                ActivityLogCont::log('Imported Products from Excel');
                return redirect('/produk')->with('success', 'Products imported successfully!');
            } catch (\Exception $e) {
                return redirect('/produk')->with('error', 'Import failed: ' . $e->getMessage());
            }
        } else {
            return redirect('/produk')->with('error', 'Unauthorized access');
        }
    }

    public function compare(Request $request) {
        $id1 = $request->input('p1');
        $id2 = $request->input('p2');

        if (!$id1 || !$id2) {
            return redirect('/produk')->with('error', 'Select 2 products to compare');
        }

        $model = new Projek();
        $p1 = $model->show('product', ['id' => $id1]);
        $p2 = $model->show('product', ['id' => $id2]);

        // Fetch categories for display
        $c1 = DB::table('category')->where('id', $p1->kategori)->value('category');
        $c2 = DB::table('category')->where('id', $p2->kategori)->value('category');

        $p1->category_name = $c1;
        $p2->category_name = $c2;

        echo view('main.header');
        echo view('main.menu');
        echo view('product.compare', compact('p1', 'p2'));
        echo view('main.footer');
    }
    private function sendDiscordNotification($message)
    {
        $webhookUrl = env('DISCORD_WEBHOOK_URL');
        if ($webhookUrl) {
            try {
                Http::post($webhookUrl, [
                    'content' => $message,
                ]);
            } catch (\Exception $e) {
                \Log::error('Failed to send Discord notification: ' . $e->getMessage());
            }
        }
    }
}
