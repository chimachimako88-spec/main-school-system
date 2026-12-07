<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {

            $table->id();

            // user account
            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            // student identification
            $table->string('student_no')
                ->unique();

            $table->foreignId('admission_id')
                ->nullable()
                ->unique()
                ->constrained()
                ->nullOnDelete();

            $table->foreignId('student_enrollment_id')
                ->nullable()
                ->unique()
                ->constrained()
                ->nullOnDelete();

            //   personal information

            $table->string('photo')->nullable();

            $table->string('first_name');

            $table->string('last_name');

            $table->string('gender');

            $table->date('date_of_birth');

            $table->date('place_of_birth');

            $table->string('email')
                ->nullable()
                ->unique();

            $table->string('phone_number')
                ->nullable();

            $table->string('country_of_origin')
                ->default('nigeria');

            $table->string('username')
                ->unique();

            // address and other information

            $table->string('address')->nullable();
            $table->string('city');
            $table->string('state');

            $table->foreignId('academic_year_id')
                ->nullable()
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('school_class_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('section')->nullable();

            $table->string('status')->default('active');

            $table->date('admission_date')->nullable();

            $table->string('previous_school')->nullable();

            $table->foreignId('parent_guardian_id')
                ->nullable()
                ->constrained()
                ->nullOnDelete();

            $table->string('relation_with_guardian');

            $table->text('note')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
