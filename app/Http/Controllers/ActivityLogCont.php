<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Projek;

class ActivityLogCont extends Controller
{
    public function index()
    {
        if (session('id') > 0) {
           if (in_array('Activity Log', session('permissions', []))) {
               $logs = DB::table('activity_log')
                   ->orderBy('created_at', 'desc')
                   ->get();

               echo view('main.header');
               echo view('main.menu');
               echo view('main.activitylog', compact('logs'));
               echo view('main.footer');
           } else {
               return redirect('/home')->with('error', 'you dont have permission');
           }
        } else {
            return redirect('/home')->with('error', 'please login first');
        }
    }

    public static function log($action, $coordinate = null)
    {
        $id=session('id');
        $username = session('username') ?? 'Guest';
        $role = session('role') ?? 'Guest';
        $ip = request()->ip();
        
        DB::table('activity_log')->insert([
            'id_user' => $id,
            'username' => $username,
            'role' => $role,
            'action' => $action,
            'ip_address' => $ip,
            'created_at' => now()
        ]);
    }
}
