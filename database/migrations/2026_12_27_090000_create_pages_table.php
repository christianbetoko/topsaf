<?php

use App\Models\Page;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            // Nom de route pour une page d'origine, vide pour une page ajoutée dans l'administration
            $table->string('key', 60)->nullable()->unique();
            $table->string('slug', 191)->unique();
            $table->string('title');
            $table->text('lead')->nullable();
            $table->string('icon', 30)->nullable();
            $table->string('image')->nullable();
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 300)->nullable();
            $table->json('content')->nullable();
            $table->json('blocks')->nullable();
            $table->json('english')->nullable();
            $table->string('menu', 30)->nullable();
            $table->boolean('in_footer')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
        Page::sync();
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
