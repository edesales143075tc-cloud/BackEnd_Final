<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_id')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->enum('gender', ['Male', 'Female']);
            $table->date('birthdate');
            $table->string('address');
            $table->foreignId('course_id')->constrained()->onDelete('cascade');
            $table->enum('year_level', ['1st', '2nd', '3rd', '4th']);
            $table->enum('status', ['active', 'inactive', 'graduated'])->default('active');
            $table->date('enrolled_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};