<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('newletter_subscribers', 'email')) {
            Schema::table('newletter_subscribers', function (Blueprint $table) {
                $table->string('email', 191)->nullable()->unique()->after('id');
            });
        }
    }

    public function down(): void
    {
        Schema::table('newletter_subscribers', fn (Blueprint $table) => $table->dropColumn('email'));
    }
};
