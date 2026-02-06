<?php

namespace App\Imports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use App\Http\Controllers\ActivityLogCont;

class UsersImport implements ToModel, WithHeadingRow, WithValidation
{
    /**
     * @param array $row
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        // Check if email already exists
        $existingUser = DB::table('users')
            ->where('email', $row['email'])
            ->first();

        if ($existingUser) {
            // Skip duplicate emails
            return null;
        }

        // Generate default password if not provided
        $password = isset($row['password']) && !empty($row['password']) 
            ? Hash::make($row['password']) 
            : Hash::make('password123');

        // Insert into database using DB facade
        $id = DB::table('users')->insertGetId([
            'username' => $row['username'],
            'email' => $row['email'],
            'password' => $password,
            'role' => isset($row['role']) ? (int)$row['role'] : 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Log the import activity
        ActivityLogCont::log('Imported User: ' . $row['username']);

        return null; // We're using DB::table, so return null
    }

    /**
     * @return array
     */
    public function rules(): array
    {
        return [
            'username' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'password' => 'nullable|string',
            'role' => 'nullable|integer|min:1|max:5',
        ];
    }
}
