<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_cards', function (Blueprint $table) {
            $table->id();

            // Student
            $table->foreignId('student_id')
                ->constrained()
                ->cascadeOnDelete();

            // Class
            $table->foreignId('school_class_id')
                ->constrained()
                ->cascadeOnDelete();

            // Academic year
            $table->foreignId('academic_year_id')
                ->constrained()
                ->cascadeOnDelete();

            // Term
            $table->string('term');

            // Class sponsor / class teacher
            $table->foreignId('teacher_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            // Publication date
            $table->date('published_at')->nullable();

            // Attendance
            $table->unsignedInteger('days_present')->nullable();
            $table->unsignedInteger('days_total')->nullable();

            // Conduct
            $table->string('conduct')->nullable();

            // Remarks
            $table->text('teacher_remark')->nullable();
            $table->text('head_remark')->nullable();

            $table->timestamps();

            // One report card per student per academic year and term
            $table->unique([
                'student_id',
                'academic_year_id',
                'term',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_cards');
    }
};
