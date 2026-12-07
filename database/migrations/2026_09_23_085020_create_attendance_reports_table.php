
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_reports', function (Blueprint $table) {
            $table->id();

            // Academic year
            $table->foreignId('academic_year_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Academic term
            $table->string('term');

            // School class
            $table->foreignId('school_class_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Optional class section
            $table->string('section')->nullable();

            // Report period
            $table->date('start_date');
            $table->date('end_date');

            // Report details
            $table->string('report_title');
            $table->text('notes')->nullable();

            // Created and updated timestamps
            $table->timestamps();

            // Improve report filtering
            $table->index([
                'academic_year_id',
                'term',
                'school_class_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_reports');
    }
};
