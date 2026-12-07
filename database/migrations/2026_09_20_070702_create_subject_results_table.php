<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subject_results', function (Blueprint $table) {
            $table->id();

            // Student
            $table->foreignId('student_id')
                ->constrained()
                ->cascadeOnDelete();

            // Subject
            $table->foreignId('subject_id')
                ->constrained()
                ->cascadeOnDelete();

            // Examination
            $table->foreignId('exam_id')
                ->constrained()
                ->cascadeOnDelete();

            // Scores
            $table->unsignedTinyInteger('ca_score');
            $table->unsignedTinyInteger('exam_score');
            $table->unsignedTinyInteger('total_score');

            // Result
            $table->string('grade', 2);
            $table->unsignedTinyInteger('grade_point');
            $table->string('remark');

            // Status
            $table->string('status')->default('draft');
            $table->integer('total')->nullable(); // or decimal/float depending on your design

            $table->timestamps();

            // Prevent duplicate result for same student,
            // subject and examination
            $table->unique([
                'student_id',
                'subject_id',
                'exam_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subject_results');
    }
};
