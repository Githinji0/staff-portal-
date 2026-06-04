<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wiki_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->foreignId('parent_id')->nullable()->constrained('wiki_categories')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('wiki_articles', function (Blueprint $table) {
            $table->foreign('category_id')->references('id')->on('wiki_categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('wiki_articles', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
        });

        Schema::dropIfExists('wiki_categories');
    }
};
