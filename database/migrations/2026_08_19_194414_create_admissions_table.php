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
        Schema::create('admissions', function (Blueprint $table) {

            $table->id();

            // admission identification

            $table->string('admission_number')
                ->unique();

            $table->foreignId('academic_year_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('admission_date');

            $table->string('first_name');

            $table->string('last_name');

            $table->enum('gender', [
                'Male',
                'Female',
            ]);

            $table->date('date_of_birth');

            $table->string('email')
                ->unique()
                ->nullable();

            $table->string('phone_number')
                ->nullable();

            $table->string('country_of_origin')
                ->default('nigeria');

            $table->string('place_of_birth')
                ->nullable();

            $table->string('address')
                ->nullable();

            $table->foreignId('school_class_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('section');

            $table->string('status')->default('pending');

            $table->enum('relationship', [
                'father',
                'mother',
                'guardian',
                'other',
            ]);

            $table->string('previous_school')
                ->nullable();

            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
