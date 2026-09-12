<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class IncrementId
{
    public static function next(string $table, string $prefix = ''): string
    {
        $max = (int) (DB::table($table)->max('id') ?? 0);

        return $prefix.str_pad((string) ($max + 1), 9, '0', STR_PAD_LEFT);
    }
}
