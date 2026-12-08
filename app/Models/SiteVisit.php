<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class SiteVisit extends Model
{
    protected $fillable = [
        'visit_date',
        'visits',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];

    public static function recordPageView(): void
    {
        $now = now();

        static::query()->upsert(
            [[
                'visit_date' => $now->toDateString(),
                'visits' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]],
            ['visit_date'],
            [
                'visits' => DB::raw('visits + 1'),
                'updated_at' => $now,
            ],
        );
    }
}
