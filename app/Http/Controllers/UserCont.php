<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Projek;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UsersExport;
use App\Imports\UsersImport;

class UserCont extends Controller
{
    public function user()
    {
        if (session('id') > 0 && in_array('User', session('permissions', []))){
        $model = new Projek();
        $data = $model->tampil('users');
        echo view('main.header');
        echo view('main.menu');
        echo view('account.user', compact('data'));
        echo view('main.footer');
        }else{
            return redirect('/home');
        }
    }

    public function getUser(Request $request)
    {
        if(session('id') > 0 && in_array('User', session('permissions', []))){
        $model = new Projek();
        $user = $model->tampil('users');
        return response()->json($user);
        }else{
            return redirect('/home');
        }
    }

    public function exportUsers()
    {
        if (session('id') > 0 && in_array('Export Import User', session('permissions', []))) {
            \App\Http\Controllers\ActivityLogCont::log('Exported Users to Excel');
            return Excel::download(new UsersExport, 'users_' . date('Y-m-d_His') . '.xlsx');
        } else {
            return redirect('/user')->with('error', 'Unauthorized access');
        }
    }

    public function importUsers(Request $request)
    {
        if (session('id') > 0 && in_array('Export Import User', session('permissions', []))) {
            $request->validate([
                'file' => 'required|mimes:xlsx,xls,csv|max:2048',
            ]);

            try {
                Excel::import(new UsersImport, $request->file('file'));
                \App\Http\Controllers\ActivityLogCont::log('Imported Users from Excel');
                return redirect('/user')->with('success', 'Users imported successfully!');
            } catch (\Exception $e) {
                return redirect('/user')->with('error', 'Import failed: ' . $e->getMessage());
            }
        } else {
            return redirect('/user')->with('error', 'Unauthorized access');
        }
    }
}
