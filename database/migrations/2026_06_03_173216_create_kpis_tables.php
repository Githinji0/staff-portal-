<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpis', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('unit')->default('count');
            $table->decimal('target_value', 12, 2)->default(100);
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->string('period_type')->default('monthly');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('kpi_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('target_value', 12, 2);
            $table->decimal('actual_value', 12, 2)->nullable();
            $table->decimal('weight', 5, 2)->default(1.00);
            $table->string('period', 7);
            $table->enum('rating', ['far_below','below','meets','exceeds','far_exceeds'])->nullable();
            $table->decimal('score_percentage', 5, 2)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['kpi_id', 'user_id', 'period']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_entries');
        Schema::dropIfExists('kpis');
    }
};
