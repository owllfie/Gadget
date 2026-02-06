<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class UsersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return DB::table('users')
            ->select(
                'id',
                'username',
                'email',
                'role',
                'created_at',
                'updated_at'
            )
            ->orderBy('id')
            ->get();
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'ID',
            'Username',
            'Email',
            'Role',
            'Created At',
            'Updated At'
        ];
    }

    /**
     * @param $user
     * @return array
     */
    public function map($user): array
    {
        return [
            $user->id,
            $user->username,
            $user->email,
            $user->role,
            $user->created_at,
            $user->updated_at
        ];
    }
}
