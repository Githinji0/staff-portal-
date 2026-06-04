<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('employee_num')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('job_title')->nullable();
            $table->enum('employment_type', ['full-time', 'part-time', 'contractor', 'intern'])->default('full-time');
            $table->date('join_date')->nullable();
            $table->string('work_location')->nullable();
            $table->string('qr_seed')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_profiles');
    }
};
