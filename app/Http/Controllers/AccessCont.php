<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccessCont extends Controller
{
    public function index()
    {
        if (session('id') > 0 && in_array('Manage Access', session('permissions', []))) {
            $accessList = DB::table('role_access')->get();
            
            $permissions = [];
            foreach ($accessList as $access) {
                $permissions[$access->role][$access->feature] = true;
            }

        $features = ['Personal Transaction', 'User', 'Report', 'Order', 'Manage Access', 'Cart', 'Product', 'Activity Log', 'Setting', 'Database', 'Export Import Product', 'Export Import User'];
            
            $roles = [
                1 => 'Customer',
                2 => 'Worker',
                3 => 'Admin',
                4 => 'Manager',
            ];

            echo view('main.header');
            echo view('main.menu');
            echo view('main.access', compact('permissions', 'features', 'roles'));
            echo view('main.footer');
        } else {
            return redirect('/home')->with('error', 'Unauthorized');
        }
    }

    public function update(Request $request)
    {
        if (session('id') > 0 && in_array('Manage Access', session('permissions', []))) {
            
            $oldPermissions = DB::table('role_access')
                ->where('role', '!=', 5)
                ->get()
                ->groupBy('role')
                ->map(function ($items) {
                    return $items->pluck('feature')->toArray();
                })->toArray();

            $inputPermissions = $request->input('permissions', []);
            $newPermissions = [];
            
            foreach ($inputPermissions as $role => $features) {
                if ($role == 5) continue;
                $newPermissions[$role] = array_keys($features);
            }

            $rolesMap = [
                1 => 'Customer',
                2 => 'Worker',
                3 => 'Admin',
                4 => 'Manager',
            ];

            $changesLog = [];

            foreach ($rolesMap as $roleId => $roleName) {
                $old = $oldPermissions[$roleId] ?? [];
                $new = $newPermissions[$roleId] ?? [];

                $added = array_diff($new, $old);
                $removed = array_diff($old, $new);

                if (!empty($added) || !empty($removed)) {
                    $detail = "$roleName: ";
                    $parts = [];
                    if (!empty($added)) $parts[] = "Added (" . implode(', ', $added) . ")";
                    if (!empty($removed)) $parts[] = "Removed (" . implode(', ', $removed) . ")";
                    $detail .= implode(', ', $parts);
                    $changesLog[] = $detail;
                }
            }
            
            DB::table('role_access')->where('role', '!=', 5)->delete();

            $inserts = [];
            foreach ($newPermissions as $role => $features) {
                foreach ($features as $feature) {
                    $inserts[] = [
                        'role' => $role,
                        'feature' => $feature,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            if (!empty($inserts)) {
                DB::table('role_access')->insert($inserts);
            }
            
            $logMessage = 'Updated Access Permissions';
            if (!empty($changesLog)) {
                $logMessage .= " - " . implode(' | ', $changesLog);
            }

            if (strlen($logMessage) > 255) {
                $logMessage = substr($logMessage, 0, 252) . '...';
            }

            ActivityLogCont::log($logMessage);

            return redirect('/manageaccess')->with('success', 'Permissions updated successfully');
        } else {
            return redirect('/home');
        }
    }
}
