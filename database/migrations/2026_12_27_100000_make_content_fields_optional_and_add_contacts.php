<?php

use App\Models\ContactInfo;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Champs facultatifs, textes longs, contacts WhatsApp, dates des événements, parrains et statistiques de visite. Aucune donnée n'est supprimée. */
return new class extends Migration
{
    /** Ces textes étaient limités à 255 caractères : au-delà, l'enregistrement échouait. */
    private const LONG = [
        'enterprises' => ['about', 'slogan', 'mission', 'vision'],
        'conferences' => ['description'],
        'formations' => ['description'],
        'addresses' => ['address'],
        'contact_infos' => ['address'],
        'slides' => ['description'],
        'history_photos' => ['description'],
    ];

    private const ADDED = [
        'contact_infos' => ['name' => 'string', 'whatsapp' => 'string'],
        'addresses' => ['contact_name' => 'string', 'phone' => 'string', 'whatsapp' => 'string', 'email' => 'string'],
        'events' => ['start_date' => 'date', 'end_date' => 'date', 'start_time' => 'string', 'location' => 'string'],
        'conferences' => ['end_date' => 'date', 'start_time' => 'string'],
        'contact_messages' => ['whatsapp' => 'string'],
        'inscription_formations' => ['code_parrain' => 'string', 'nom_parrain' => 'string', 'postnom_parrain' => 'string', 'whatsapp_parrain' => 'string'],
        'inscription_conferences' => ['nom_parrain' => 'string', 'postnom_parrain' => 'string', 'whatsapp_parrain' => 'string'],
        'stats' => ['source' => 'string'],
    ];

    public function up(): void
    {
        foreach (self::LONG as $table => $columns) {
            Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                foreach ($columns as $column) {
                    $blueprint->text($column)->nullable()->change();
                }
            });
        }

        Schema::table('formations', fn (Blueprint $table) => $table->string('code')->nullable()->change());
        Schema::table('contact_messages', fn (Blueprint $table) => $table->string('email')->nullable()->change());
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('category_product_id')->nullable()->change();
            $table->integer('stock')->nullable()->default(null)->change();
            $table->decimal('price', 10, 2)->nullable()->default(null)->change();
            $table->string('devise')->nullable()->default('USD')->change();
        });
        Schema::table('inscription_formations', function (Blueprint $table) {
            $table->string('email', 191)->nullable()->change();
            $table->unsignedBigInteger('formation_id')->nullable()->change();
        });
        Schema::table('inscription_conferences', fn (Blueprint $table) => $table->string('email', 191)->nullable()->change());

        foreach (self::ADDED as $table => $columns) {
            $columns = array_filter($columns, fn ($column) => ! Schema::hasColumn($table, $column), ARRAY_FILTER_USE_KEY);
            if ($columns) {
                Schema::table($table, function (Blueprint $blueprint) use ($columns) {
                    foreach ($columns as $column => $type) {
                        $blueprint->{$type}($column)->nullable();
                    }
                });
            }
        }

        if (! Schema::hasColumn('contact_infos', 'is_general')) {
            Schema::table('contact_infos', function (Blueprint $table) {
                $table->boolean('is_general')->default(false);
                $table->boolean('is_active')->default(true);
            });
            // Le numéro affiché jusqu'ici en haut du site devient le contact général
            ContactInfo::whereNotNull('phone')->orderBy('id')->first()?->forceFill(['is_general' => true])->save();
        }

        if (! Schema::hasColumn('site_visits', 'visitors')) {
            Schema::table('site_visits', fn (Blueprint $table) => $table->unsignedBigInteger('visitors')->default(0));
        }
        if (! Schema::hasTable('page_views')) {
            Schema::create('page_views', function (Blueprint $table) {
                $table->date('visit_date');
                $table->string('path', 150);
                $table->unsignedBigInteger('views')->default(0);
                $table->primary(['visit_date', 'path']);
            });
        }
        if (! Schema::hasTable('daily_visitors')) {
            Schema::create('daily_visitors', function (Blueprint $table) {
                $table->date('visit_date');
                $table->char('visitor', 64);
                $table->primary(['visit_date', 'visitor']);
            });
        }
    }

    /** Les colonnes ajoutées sont retirées ; les champs restent facultatifs, sinon les lignes déjà vides bloqueraient le retour. */
    public function down(): void
    {
        Schema::dropIfExists('daily_visitors');
        Schema::dropIfExists('page_views');
        foreach ([...self::ADDED, 'site_visits' => ['visitors' => '']] as $table => $columns) {
            Schema::table($table, fn (Blueprint $blueprint) => $blueprint->dropColumn(array_keys($columns)));
        }
        Schema::table('contact_infos', fn (Blueprint $table) => $table->dropColumn(['is_general', 'is_active']));
    }
};
