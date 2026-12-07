
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();

            // Attendance session
            $table->foreignId('attendance_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // Student
            $table->foreignId('student_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // Attendance status
            $table->string('status')->default('present');

            // Optional explanation
            $table->text('remarks')->nullable();

            // Created and updated timestamps
            $table->timestamps();

            // A student can have only one record
            // for the same attendance session
            $table->unique([
                'attendance_id',
                'student_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
