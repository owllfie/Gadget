<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Projek extends Model
{
    function tampil($table)
    {
        return DB::table($table)->get();
    }
    function show($table, $where)
    {
        return DB::table($table)->where($where)->first();
    }
    function tambah($table, $data)
    {
        $id = DB::table($table)->insertGetId($data);
        return DB::table($table)->where('id', $id)->first();
    }
    function tambahwhere($table, $where, $data)
    {
        return DB::table($table)->where($where)->insert($data);
    }
    function edit($table, $data, $where)
    {
        return DB::table($table)->where($where)->update($data);
    }
    function hapus($table, $where)
    {
        return DB::table($table)->where($where)->delete();
    }
    function join($table1, $table2, $on, $select = ['*'])
    {
        return DB::table($table1)->leftJoin($table2, $on[0], '=', $on[1])
            ->select($select)
            ->get();
    }
    function multijoin($table1, $table2, $table3, $on, $select = ['*'])
    {
        return DB::table($table1)
            ->leftJoin($table2, $on[0][0], '=', $on[0][1])
            ->leftJoin($table3, $on[1][0], '=', $on[1][1])
            ->select($select)
            ->get();
    }

    function joinwhere($table1, $table2, $on, $select = ['*'], $where)
    {
        return DB::table($table1)->leftJoin($table2, $on[0], '=', $on[1])
            ->select($select)
            ->where($where)
            ->get()
            ->first();
    }
    function search($table1, $joins = [], $where = [], $search = null, $searchColumns = [], $select = ['*'], $orderBy = null, $paginate = null)
    {
        $query = DB::table($table1);

        // Apply joins dynamically
        foreach ($joins as $join) {
            $query->join($join[0], $join[1], '=', $join[2]);
        }

        // Apply where filters
        if (!empty($where)) {
            foreach ($where as $key => $value) {
                if (!empty($value)) {
                    $query->where($key, $value);
                }
            }
        }

        // Apply search filters
        if (!empty($search) && !empty($searchColumns)) {
            $query->where(function ($q) use ($search, $searchColumns) {
                foreach ($searchColumns as $index => $col) {
                    if ($index === 0) {
                        $q->where($col, 'like', "%{$search}%");
                    } else {
                        $q->orWhere($col, 'like', "%{$search}%");
                    }
                }
            });
        }
        if ($orderBy) {
            $query->orderBy($orderBy[0], $orderBy[1]);
        }
        if ($paginate) {
            return $query->paginate($paginate);
        }
        return $query->select($select)->get();
    }

    function getJoinData(
        $main,
        $joins = [],
        $select = ['*'],
        $where = null,
        $single = false,
        $orderBy = null,
        $paginate = null,
        $startDate = null,
        $endDate = null,
        $dateColumn = 'created_at'
    ) {
        $query = DB::table($main);

        // Apply joins dynamically
        foreach ($joins as $join) {
            // Each join array format: ['table', 'main_column', 'alt_column']
            $query->join($join[0], $join[1], '=', $join[2]);
        }

        // Optional WHERE condition
        if ($where) {
            $query->where($where);
        }

        // Select columns
        $query->select($select);
        if ($orderBy) {
            $query->orderBy($orderBy[0], $orderBy[1]);
        }
        if ($paginate) {
            return $query->paginate($paginate);
        }
        if ($startDate && $endDate) {
            $query->whereBetween($dateColumn, [$startDate, $endDate]);
        }

        // Return one or multiple records
        return $single ? $query->first() : $query->get();
    }
    function getData($table, $where = null, $startDate = null, $endDate = null, $orderBy = null, $dateColumn = 'created_at')
    {
        $query = DB::table($table);
        if ($where) {
            $query->where($where);
        }
        if ($orderBy) {
            $query->orderBy($orderBy[0], $orderBy[1]);
        }
        if ($startDate && $endDate) {
            $query->whereBetween($dateColumn, [$startDate, $endDate]);
        }
        return $query->get();
    }
}
