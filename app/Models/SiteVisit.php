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

    /** Page vue et visiteur du jour. L'empreinte est à sens unique, change chaque jour et est effacée le lendemain. */
    public static function record(string $path, string $visitor): void
    {
        static::recordPageView();
        $today = now()->toDateString();
        DB::table('page_views')->upsert([['visit_date' => $today, 'path' => mb_substr($path, 0, 150), 'views' => 1]], ['visit_date', 'path'], ['views' => DB::raw('views + 1')]);
        if (DB::table('daily_visitors')->insertOrIgnore(['visit_date' => $today, 'visitor' => hash_hmac('sha256', $today.'|'.$visitor, (string) config('app.key'))])) {
            static::query()->whereDate('visit_date', $today)->increment('visitors');
            DB::table('daily_visitors')->where('visit_date', '<', $today)->delete();
        }
    }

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
