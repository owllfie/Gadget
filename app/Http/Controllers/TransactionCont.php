<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projek;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionCont extends Controller
{
    public function checkout($id)
    {
        if (session('id') > 0) {
            $model = new Projek();
            $where = ['id' => $id];
            $product = $model->show('product', $where);
            if($product->stok < 1){
                return back()->intended()->with('error', 'stok habis');
            }
            echo view('main.header');
            echo view('main.menu');
            echo view('transaction.beli', ['product' => $product]);
            echo view('main.footer');
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }
    public function checkoutaction(Request $request, $id)
    {
        if (session('id') > 0) {
            $model = new Projek();
            $where = array('id' => $id);
            $product = $model->show('product', $where);
            
            if ($product->stok < $request->input('jumlah')) {
                 return back()->with('error', 'Stok tidak mencukupi.');
            }

            $customer = $model->show('customer', ['id_user' => session('id')]);
            $pesanan = $model->tambah('pesanan', [
                'customer' => $customer->id,
                'tanggal' => now(),
                'total_harga' => $product->harga,
                'status' => 'Belum Dibayar'
            ]);

            $transaksi = $model->tambah('transaksi', [
                'tanggal' => now(),
                'totalharga' => $product->harga,
                'metode' => $request->input('metode'),
                'id_pesanan' => $pesanan->id
            ]);

            $detail = $model->tambah('detail_pesanan', [
                'id_transaksi' => $transaksi->id,
                'id_produk' => $product->id,
                'jumlah' => $request->input('jumlah'),
                'harga_satuan' => $product->harga,
                'subtotal' => $product->harga * $request->input('jumlah'),
                'created_at' => now()
            ]);

            ActivityLogCont::log('Checked Out Product: ' . $id);
            return redirect('/struk');
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }
    public function struk()
    {
        if (session('id') > 0) {
            $data = DB::table('pesanan')
                ->leftJoin('customer', 'pesanan.customer', '=', 'customer.id')
                ->leftJoin('transaksi', 'pesanan.id', '=', 'transaksi.id_pesanan')
                ->leftJoin('detail_pesanan', 'transaksi.id', '=', 'detail_pesanan.id_transaksi')
                ->leftJoin('product', 'detail_pesanan.id_produk', '=', 'product.id')
                ->select(
                    'customer.nama',
                    'product.nama_produk',
                    'transaksi.metode',
                    'detail_pesanan.jumlah',
                    'product.harga',
                    'detail_pesanan.subtotal',
                    'pesanan.tanggal',
                    'pesanan.id'
                )
                ->where('customer.id_user', session('id'))
                ->orderBy('pesanan.id', 'desc')
                ->first();
            echo view('main.header');
            echo view('main.menu');
            echo view('transaction.struk', ['a' => $data]);
            echo view('main.footer');
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }
    public function uploadbukti(Request $request, $id)
    {
        if(session('id')>0){
        $request->validate([
            'bukti' => 'required|image|mimes:jpeg,png,jpg|max:2048', // Maks 2MB
        ]);

        if ($request->hasFile('bukti')) {
            $file = $request->file('bukti');
            $nama_file = time() . "_" . $file->getClientOriginalName();
            $file->storeAs('public/buktibayar', $nama_file);
            DB::table('transaksi')
                ->where('id_pesanan', $id)
                ->update([
                    'bukti_pembayaran' => $nama_file,
                ]);
            DB::table('pesanan')
                ->where('id', $id)
                ->update([
                    'status' => 'Menunggu Konfirmasi Seller',
                ]);
            ActivityLogCont::log('Uploaded Payment Proof: ' . $id);
            return redirect('/home')->with('success', 'Terimakasih telah berbelanja ditoko kami');
        }
        return redirect()->back()->with('error', 'Gagal upload.');
    }else{
        return redirect('/home')->with('error', 'please login first');
    }
    }
    public function transaction(Request $request)
    {
        if(session('id')>0){
            if(in_array('Personal Transaction', session('permissions', []))){
        $startDate = $request->input('startDate', now()->startOfMonth());
        $endDate = $request->input('endDate', now());
        $model = new Projek();
        $data = $model->getJoinData(
            'pesanan',
            [
                ['customer', 'pesanan.customer', 'customer.id'],
                ['transaksi', 'pesanan.id', 'transaksi.id_pesanan'],
                ['detail_pesanan', 'transaksi.id', 'detail_pesanan.id_transaksi'],
                ['product', 'detail_pesanan.id_produk', 'product.id'],
                ['users', 'customer.id_user', 'users.id']
            ],
            [
                'product.nama_produk',
                'transaksi.metode',
                'pesanan.tanggal',
                'detail_pesanan.jumlah',
                'detail_pesanan.subtotal',
                'pesanan.status',
                'pesanan.id'
            ],
            [['users.id', '=', \session('id')]],
            false,
            ['pesanan.tanggal', 'desc'],
            null,
            $startDate,
            $endDate,
            'pesanan.tanggal'
        );
        echo view('main.header');
        echo view('main.menu');
        echo view('transaction.transaction', compact('data'));
        echo view('main.footer');
    }else{
        return redirect('/home');
    }
    }else{
        return redirect('/home')->with('error', 'please login first');
    }
    }
    public function cartcheckout($id)
    {
        if (session('id') > 0) {
            $model = new Projek();
            $where = ['id' => $id];
            $product = $model->show('product', $where);
            echo view('main.header');
            echo view('main.menu');
            echo view('transaction.beli', ['product' => $product]);
            echo view('main.footer');
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }
    public function cartcheckoutaction(Request $request, $id)
    {
        if (session('id') > 0) {
            $model = new Projek();
            $where = array('id' => $id);
            $product = $model->show('product', $where);

            if ($product->stok < $request->input('jumlah')) {
                 return back()->with('error', 'Stok tidak mencukupi.');
            }

            $customer = $model->show('customer', ['id_user' => session('id')]);
            $pesanan = $model->tambah('pesanan', [
                'customer' => $customer->id,
                'tanggal' => now(),
                'total_harga' => $product->harga,
                'status' => 'Belum Dibayar'
            ]);

            $transaksi = $model->tambah('transaksi', [
                'tanggal' => now(),
                'totalharga' => $product->harga,
                'metode' => $request->input('metode'),
                'id_pesanan' => $pesanan->id
            ]);

            $detail = $model->tambah('detail_pesanan', [
                'id_transaksi' => $transaksi->id,
                'id_produk' => $product->id,
                'jumlah' => $request->input('jumlah'),
                'harga_satuan' => $product->harga,
                'subtotal' => $product->harga * $request->input('jumlah'),
                'created_at' => now()
            ]);

            ActivityLogCont::log('Checked Out Product: ' . $id);
            return redirect('/struk');
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }
    public function checkoutPreview(Request $request)
    {
        if (session('id') > 0) {
        $cartIds = $request->input('cart_ids');

        if (empty($cartIds)) {
            return back()->with('error', 'Pilih minimal satu produk untuk dicheckout.');
        }

        $items = DB::table('cart')
            ->join('product', 'cart.id_produk', '=', 'product.id')
            ->select('cart.*', 'product.nama_produk', 'product.harga', 'product.foto', DB::raw('cart.jumlah * product.harga as subtotal'))
            ->whereIn('cart.id', $cartIds)
            ->get();

        $total = $items->sum('subtotal');

        echo view('main.header');
        echo view('main.menu');
        echo view('transaction.checkout_multiple', compact('items', 'total'));
        echo view('main.footer');
    }else{
        return redirect('/home')->with('error', 'please login first');
    }
    }

    public function processMultipleCheckout(Request $request)
    {
        if(session('id')>0){
        $cartIds = $request->input('cart_ids');
        if (empty($cartIds)) {
            return redirect('/cart')->with('error', 'No items selected.');
        }

        $model = new Projek();
        $customer = DB::table('customer')->where('id_user', session('id'))->value('id');

        $items = DB::table('cart')
            ->join('product', 'cart.id_produk', '=', 'product.id')
            ->select('cart.*', 'product.harga', 'product.id as id_produk')
            ->whereIn('cart.id', $cartIds)
            ->get();

        foreach ($items as $item) {
             $product = DB::table('product')->where('id', $item->id_produk)->first();
             if ($product->stok < $item->jumlah) {
                 return redirect('/cart')->with('error', 'Stok tidak mencukupi untuk produk: ' . $product->nama_produk);
             }
        }

        $totalBelanja = $items->sum(function ($item) {
            return $item->jumlah * $item->harga;
        });

        $pesanan = $model->tambah('pesanan', [
            'customer' => $customer,
            'tanggal' => now(),
            'total_harga' => $totalBelanja,
            'status' => 'Belum Dibayar'
        ]);

        $transaksi = $model->tambah('transaksi', [
            'tanggal' => now(),
            'totalharga' => $totalBelanja,
            'metode' => $request->input('metode'),
            'id_pesanan' => $pesanan->id
        ]);

        foreach ($items as $item) {
            $model->tambah('detail_pesanan', [
                'id_transaksi' => $transaksi->id,
                'id_produk' => $item->id_produk,
                'jumlah' => $item->jumlah,
                'harga_satuan' => $item->harga,
                'subtotal' => $item->jumlah * $item->harga,
                'created_at' => now()
            ]);

            DB::table('cart')->where('id', $item->id)->delete();
        }

        ActivityLogCont::log('Checked Out Cart IDs: ' . implode(', ', $cartIds));
        return redirect('/strukmultiple')->with('success', 'Pesanan berhasil dibuat!');
    }else{
        return redirect('/home')->with('error', 'please login first');
    }
    }
    public function strukmultiple()
    {
        if (session('id') > 0) {
            $header = DB::table('pesanan')
                ->leftJoin('customer', 'pesanan.customer', '=', 'customer.id')
                ->leftJoin('transaksi', 'pesanan.id', '=', 'transaksi.id_pesanan')
                ->leftJoin('detail_pesanan', 'transaksi.id', '=', 'detail_pesanan.id_transaksi')
                ->leftJoin('product', 'detail_pesanan.id_produk', '=', 'product.id')
                ->select(
                    'customer.nama',
                    'product.nama_produk',
                    'transaksi.metode',
                    'detail_pesanan.jumlah',
                    'product.harga',
                    'detail_pesanan.subtotal',
                    'pesanan.tanggal',
                    'pesanan.id',
                )
                ->where('customer.id_user', session('id'))
                ->orderBy('pesanan.id', 'desc')
                ->first();

            $items = DB::table('detail_pesanan')
                ->leftJoin('product', 'detail_pesanan.id_produk', '=', 'product.id')
                ->select(
                    'product.nama_produk',
                    'detail_pesanan.jumlah',
                    'detail_pesanan.harga_satuan',
                    'detail_pesanan.subtotal'
                )
                ->where('detail_pesanan.id_transaksi', function ($query) use ($header) {
                    $query->select('id')
                        ->from('transaksi')
                        ->where('id_pesanan', $header->id)
                        ->limit(1);
                })
                ->get();

            echo view('main.header');
            echo view('main.menu');
            echo view('transaction.strukmultiple', [
                'header' => $header,
                'items' => $items
            ]);
            echo view('main.footer');
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }

    public function pesanan()
    {
        if (session('id') > 0) {
            if (in_array('Order', session('permissions', []))) {
                $data = DB::table('pesanan')
                    ->join('customer', 'pesanan.customer', '=', 'customer.id')
                    ->join('users', 'customer.id_user', '=', 'users.id')
                    ->join('transaksi', 'pesanan.id', '=', 'transaksi.id_pesanan')
                    ->select(
                        'pesanan.id',
                        'customer.nama',
                        'pesanan.tanggal',
                        'pesanan.total_harga',
                        'transaksi.metode',
                        'transaksi.bukti_pembayaran',
                        'pesanan.status'
                    )
                    ->where('pesanan.status', 'Menunggu Konfirmasi Seller')
                    ->orderBy('pesanan.tanggal', 'desc')
                    ->get();

                echo view('main.header');
                echo view('main.menu');
                echo view('transaction.pesanan', compact('data'));
                echo view('main.footer');
            } else {
                return redirect('/home')->with('error', 'you dont have permission');
            }
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }

    public function approve($id)
    {
        if (session('id') > 0) {
            if (in_array('Order', session('permissions', []))) {
                DB::table('pesanan')
                    ->where('id', $id)
                    ->update(['status' => 'Dikirim']);

                ActivityLogCont::log('Approved Order ID: ' . $id);

                return redirect('/pesanan')->with('success', 'Pesanan berhasil disetujui, barang segera dikirim.');
            } else {
                return redirect('/home')->with('error', 'you dont have permission');
            }
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }

    public function complete($id)
    {
        if (session('id') > 0) {
            DB::table('pesanan')
                ->where('id', $id)
                ->update(['status' => 'Selesai']);

            ActivityLogCont::log('Completed Order ID: ' . $id);

            return back()->with('success', 'Pesanan telah diterima dan diselesaikan.');
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }
}
