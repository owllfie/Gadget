<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class DatabaseCont extends Controller
{
    public function backup()
    {
        if (session('id') > 0 && in_array('Database', session('permissions', []))) {
            $filename = "backup-" . date('Y-m-d-H-i-s') . ".sql";
            $path = storage_path("app/public/" . $filename);

            $dbName = env('DB_DATABASE');
            $username = env('DB_USERNAME');
            $password = env('DB_PASSWORD');
            $host = env('DB_HOST');
            
            $mysqldumpPath = "C:\\xampp\\mysql\\bin\\mysqldump.exe";
            
            $command = "\"{$mysqldumpPath}\" --user={$username} --password={$password} --host={$host} {$dbName} > {$path}";
            
            if (empty($password)) {
                 $command = "\"{$mysqldumpPath}\" --user={$username} --host={$host} {$dbName} > {$path}";
            }

            try {
                exec($command, $output, $returnVar);

                if ($returnVar !== 0) {
                     return back()->with('error', 'Backup failed. Check if mysqldump is installed/in PATH.');
                }

                ActivityLogCont::log('Created Database Backup: ' . $filename);

                return response()->download($path)->deleteFileAfterSend(true);
            } catch (\Exception $e) {
                return back()->with('error', 'Backup failed: ' . $e->getMessage());
            }

        } else {
             return redirect('/home')->with('error', 'Unauthorized');
        }
    }

    public function importView()
    {
        if (session('id') > 0 && in_array('Database', session('permissions', []))) {
            echo view('main.header');
            echo view('main.menu');
            echo view('main.import_db');
            echo view('main.footer');
        } else {
            return redirect('/home')->with('error', 'Unauthorized');
        }
    }

    public function import(Request $request)
    {
        if (session('id') > 0 && in_array('Database', session('permissions', []))) {
            $request->validate([
                'sql_file' => 'required|file|mimes:sql,txt'
            ]);

            $file = $request->file('sql_file');
            
            $sql = file_get_contents($file->getRealPath());
            
            try {
                DB::unprepared($sql);
                ActivityLogCont::log('Imported Database');
                return redirect('/home')->with('success', 'Database successfully imported!');
            } catch (\Exception $e) {
                return back()->with('error', 'Import failed: ' . $e->getMessage());
            }
        } else {
             return redirect('/home')->with('error', 'Unauthorized');
        }
    }
}
