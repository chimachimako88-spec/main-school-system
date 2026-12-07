<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();

            // Enrollment identification
            $table->string('enrollment_no')->unique();

            // Student
            $table->foreignId('admission_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Academic information
            $table->foreignId('academic_year_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('school_class_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('section')->nullable();

            // Enrollment information
            $table->date('enrollment_date');

            $table->enum('status', [
                'active',
                'pending',
                'cancelled',
            ])->default('active');

            // Previous school
            $table->string('previous_school')->nullable();

            // Parent / Guardian
            $table->foreignId('parent_guardian_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Additional information
            $table->text('notes')->nullable();

            $table->timestamps();

            // Prevent the same student from being enrolled
            // twice in the same academic year.
            $table->unique([
                'admission_id',
                'academic_year_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_enrollments');
    }
};
