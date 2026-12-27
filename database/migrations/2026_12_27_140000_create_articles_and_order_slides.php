<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Actualités et leurs catégories ; ordre des images du slider d'accueil. */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('article_categories')) {
            Schema::create('article_categories', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('slug', 191)->unique();
                $table->timestamps();
            });
            foreach (['sante' => 'Santé', 'formations' => 'Formations', 'conferences-et-bbs' => 'Conférences et BBS', 'vie-de-l-association' => 'Vie de l’association'] as $slug => $name) {
                DB::table('article_categories')->insert(['name' => $name, 'slug' => $slug, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
        if (! Schema::hasTable('articles')) {
            Schema::create('articles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('article_category_id')->nullable()->constrained()->nullOnDelete();
                $table->string('title');
                $table->string('slug', 191)->unique();
                $table->text('excerpt')->nullable();
                $table->longText('content')->nullable();
                $table->string('image')->nullable();
                $table->json('images')->nullable();
                $table->string('video_url')->nullable();
                $table->boolean('is_active')->default(true);
                $table->boolean('is_featured')->default(false);
                $table->timestamp('published_at')->nullable()->index();
                $table->timestamps();
            });
        }
        Schema::table('slides', function (Blueprint $table) {
            $table->string('title')->nullable()->change();
            if (! Schema::hasColumn('slides', 'position')) {
                $table->unsignedInteger('position')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles');
        Schema::dropIfExists('article_categories');
        Schema::table('slides', fn (Blueprint $table) => $table->dropColumn('position'));
    }
};
