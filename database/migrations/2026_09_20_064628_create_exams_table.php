<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exams', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('exam_code')->unique();

            $table->foreignId('academic_year_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('term');
            $table->string('status')->default('scheduled')->index();

            $table->date('start_date')->index();
            $table->date('end_date');

            $table->text('instructions')->nullable();

            $table->softDeletes();
            $table->timestamps();

            $table->index(['academic_year_id', 'term']);
        });

        Schema::create('exam_subjects', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('subject_id')
                ->constrained()
                ->restrictOnDelete();

            $table->date('exam_date');
            $table->time('start_time');
            $table->time('end_time');

            $table->unsignedInteger('max_marks')->default(100);
            $table->unsignedInteger('pass_marks')->nullable();

            $table->timestamps();

            $table->unique(['exam_id', 'subject_id']);
        });

        Schema::create('exam_classes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('school_class_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique(['exam_id', 'school_class_id']);
        });
    }

    public function down(): void
    {
        // Children first, then the parent they reference.
        Schema::dropIfExists('exam_classes');
        Schema::dropIfExists('exam_subjects');
        Schema::dropIfExists('exams');
    }
};
