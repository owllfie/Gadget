<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projek;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Rules\ReCaptcha;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class MainCont extends Controller
{
    public function home()
    {
        $model = new Projek();
        $isi = DB::table('product')
            ->join('category', 'product.kategori', '=', 'category.id')
            ->select('product.*', 'category.category')
            ->orderBy('product.jumlah_pembelian', 'desc')
            ->limit(3)
            ->get();
        echo view('main.header');
        echo view('main.menu');
        echo view('main.home', compact('isi'));
        echo view('main.footer');
    }

    public function loginform(Request $request)
    {
        if (session('id') < 1) {
            if ($request->input('captcha_mode') == 'math') {
                $request->validate([
                    'email' => 'required|email',
                    'password' => 'required|min:8',
                    'math_answer' => 'required|integer',
                ]);

                if ($request->input('math_answer') != session('math_captcha_sum')) {
                    return redirect()->intended('login')->with('error', 'Incorrect math answer.');
                }
            } else {
                $request->validate([
                    'email' => 'required|email',
                    'password' => 'required|min:8',
                    'g-recaptcha-response' => ['required', new ReCaptcha]
                ]);
            }

            $email = $request->input('email');
            $password = $request->input('password');

            $data = User::where('email', $email)->first();

            if ($data && $data->password == $password) {
                if ($data->email_verified_at != null) {
                    $request->session()->put('id', $data->id);
                    $request->session()->put('username', $data->username);
                    $request->session()->put('role', $data->role);
                    $permissions = DB::table('role_access')->where('role', $data->role)->pluck('feature')->toArray();
                    $request->session()->put('permissions', $permissions);
                    $request->session()->put('password', $data->password);
                    ActivityLogCont::log('Logged In');
                    return redirect()->intended('home')->with('logged in successfully');
                } else {
                    return redirect()->intended('login')->with('error', 'enter the correct username or password or verify your email');
                }
            } else {
                return redirect()->intended('login')->with('error', 'enter the correct username or password');
            }
        } else {
            return redirect('/home');
        }
    }
    public function logout(Request $request)
    {
        if (session('id') > 0) {
            ActivityLogCont::log('Logged Out');
            $request->session()->flush();
            return redirect('home')->with('logged out successfully');
        } else {
            return redirect('/home');
        }
    }

    public function register()
    {
        if (session('id') < 1) {
            $model = new Projek;
            $model->join('customer', 'users', ['customer.id_user', 'users.id'], ['customer.*', 'users.*']);
            echo view('main.header');
            echo view('main.menu');
            echo view('account.register');
            echo view('main.footer');
        } else {
            return redirect('/home');
        }
    }
    public function registeraction(Request $request)
    {
        if (session('id') < 1) {
            $request->validate([
                'nama' => 'required',
                'jeniskelamin' => 'required',
                'email' => 'required|email|unique:users,email',
                'username' => 'required',
                'password' => 'required|min:8'
            ]);

            $user = User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => $request->password,
                'role' => 1,
                'created_at' => now()
            ]);

            DB::table('customer')->insert([
                'nama' => $request->nama,
                'jeniskelamin' => $request->jeniskelamin,
                'id_user' => $user->id,
                'created_at' => now()
            ]);

            event(new \Illuminate\Auth\Events\Registered($user));
            ActivityLogCont::log('Registered');

            echo view('main.header');
            echo view('main.menu');
            echo view('account.waitverif');
            echo view('main.footer');
        } else {
            return redirect('/home');
        }
    }

    public function verifyEmail(Request $request, $id, $hash)
    {
        if (session('id') < 1) {
            $user = User::find($id);

            if (!$user) {
                return redirect('/login')->with('error', 'User not found.');
            }

            if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
                return redirect('/login')->with('error', 'Invalid verification link.');
            }

            if ($user->hasVerifiedEmail()) {
                return redirect('/home')->with('status', 'Email already verified!');
            }

            if ($user->markEmailAsVerified()) {
                event(new \Illuminate\Auth\Events\Verified($user));
            }
            ActivityLogCont::log('Verified');

            return redirect('/home')->with('status', 'Email has been verified!');
        } else {
            return redirect('/home');
        }
    }
    public function settingshow($id)
    {
        if (session('id') > 0) {
            if (in_array('Setting', session('permissions', []))) {
                $where = array('id' => $id);
                $model = new Projek();
                $data = $model->show('setting', $where);
                echo view('main.header');
                echo view('main.menu');
                echo view('main.setting', ['setting' => $data]);
                echo view('main.footer');
            } else {
                return redirect('/home');
            }
        } else {
            return redirect('/home');
        }
    }
    public function setting(Request $request, $id)
    {
        if (session('id') > 0 && in_array('Setting', session('permissions', []))) {
            $where = array('id' => $request->input('id'));
            $model = new Projek();
            $dataLama = $model->show('setting', $where);
            $data = array(
                'nama_perusahaan' => $request->input('nama_perusahaan'),
                'alamat_perusahaan' => $request->input('alamat_perusahaan'),
                'admin' => $request->input('admin'),
                'nomor_kontak' => $request->input('nomor_kontak'),
            );
            if ($request->hasFile('logo')) {
                $data['logo_perusahaan'] = $request->file('logo')->store('covers', 'public');
            } else {
                $data['logo_perusahaan'] = $dataLama?->logo_perusahaan ?? null;
            }
            $model = new Projek();
            $model->edit('setting', $data, $where);
            ActivityLogCont::log('Edited Setting');
            return redirect()->intended('home');
        } else {
            return back();
        }
    }
    public function laporan(Request $request)
    {
        if (session('id') > 0) {
            if (in_array('Report', session('permissions', []))) {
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
                    ],
                    [
                        'customer.nama',
                        'product.nama_produk',
                        'transaksi.metode',
                        'pesanan.tanggal',
                        'detail_pesanan.jumlah',
                        'detail_pesanan.subtotal',
                    ],
                    null,
                    false,
                    ['pesanan.tanggal', 'desc'],
                    null,
                    $startDate,
                    $endDate,
                    'pesanan.tanggal'
                );
                $totalSales = $data->sum('subtotal');
                echo view('main.header');
                echo view('main.menu');
                echo view('report.laporan', compact('data', 'startDate', 'endDate', 'totalSales'));
                echo view('main.footer');
            } else {
                return redirect('/home');
            }
        }
    }
    public function exportPDF(Request $request)
    {
        if (!in_array('Report', session('permissions', []))) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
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
            ],
            [
                'customer.nama',
                'product.nama_produk',
                'transaksi.metode',
                'pesanan.tanggal',
                'detail_pesanan.jumlah',
                'detail_pesanan.subtotal',
            ],
            null,
            false,
            ['pesanan.tanggal', 'desc'],
            null,
            $startDate,
            $endDate,
            'pesanan.tanggal'
        );
        $totalSales = $data->sum('subtotal');
        $pdf = Pdf::loadView('print', compact('data', 'totalSales', 'startDate', 'endDate'));
        ActivityLogCont::log('Exported PDF');
        return $pdf->download('laporan.pdf');
    }
    public function exportExcel(Request $request)
    {
        if (!in_array('Report', session('permissions', []))) {
            return redirect('/home')->with('error', 'Unauthorized');
        }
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
            ],
            [
                'customer.nama',
                'product.nama_produk',
                'transaksi.metode',
                'pesanan.tanggal',
                'detail_pesanan.jumlah',
                'detail_pesanan.subtotal',
            ],
            null,
            false,
            ['pesanan.tanggal', 'desc'],
            null,
            $startDate,
            $endDate,
            'pesanan.tanggal'
        );
        ActivityLogCont::log('Exported Excel');
        return Excel::download(new LaporanExport($data), 'laporan.xlsx');
    }
    public function timeReport(Request $request)
    {
        if (session('id') > 0) {
            if (in_array('Report', session('permissions', []))) {
                
                $reportType = $request->input('reportType', 'monthly'); // monthly or yearly
                $year = $request->input('year', date('Y'));
                $chartType = $request->input('chartType', 'bar');
                
                $query = DB::table('pesanan')
                           ->whereNotNull('tanggal');

                if ($reportType == 'monthly') {
                    $data = $query->whereYear('tanggal', $year)
                                  ->select(DB::raw('MONTH(tanggal) as label'), DB::raw('SUM(total_harga) as total'))
                                  ->groupBy('label')
                                  ->orderBy('label')
                                  ->get();
                    
                    // Map numeric months to names
                    $data = $data->map(function($item) {
                        $item->label = date('F', mktime(0, 0, 0, $item->label, 10));
                        return $item;
                    });
                } elseif ($reportType == 'all_time') {
                     $data = $query->select(DB::raw("DATE_FORMAT(tanggal, '%Y-%m') as label"), DB::raw('SUM(total_harga) as total'))
                                  ->groupBy('label')
                                  ->orderBy('label')
                                  ->get();
                } else {
                    // Yearly
                    $data = $query->select(DB::raw('YEAR(tanggal) as label'), DB::raw('SUM(total_harga) as total'))
                                  ->groupBy('label')
                                  ->orderBy('label')
                                  ->get();
                }

                $availableYears = DB::table('pesanan')
                    ->select(DB::raw('YEAR(tanggal) as year'))
                    ->distinct()
                    ->orderBy('year', 'desc')
                    ->pluck('year');

                echo view('main.header');
                echo view('main.menu');
                echo view('report.timelaporan', compact('data', 'reportType', 'year', 'chartType', 'availableYears'));
                echo view('main.footer');
            } else {
                return redirect('/home')->with('error', 'Unauthorized');
            }
        } else {
            return redirect('/home')->with('error', 'Please login first');
        }
    }
    public function guide()
    {
        if (session('id') > 0) {
            echo view('main.header');
            echo view('main.menu');
            echo view('main.guide');
            echo view('main.footer');
        } else {
            return redirect('/home')->with('error', 'Please login first');
        }
    }
}