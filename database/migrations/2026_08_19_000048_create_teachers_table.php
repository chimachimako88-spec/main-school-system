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
        Schema::create('teachers', function (Blueprint $table) {

            // primary key
            $table->id();

            // teacher identification

            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            $table->foreignId('staff_id')
                ->nullable()
                ->constrained('staffs')
                ->nullOnDelete();

            $table->string('employment_number')
                ->unique();

            $table->date('join_date');

            // personal information

            $table->string('first_name');

            $table->string('last_name');

            $table->string('gender');

            $table->date('date_of_birth');

            $table->string('email')->unique();

            $table->string('photo')->nullable();

            $table->string('phone_number');

            $table->string('country_of_origin')
                ->default('nigeria');

            $table->string('alt_number')->nullable();

            $table->string('address')
                ->nullable();

            $table->string('state');

            $table->string('city');

            // professional information

            $table->string('qualification');
            $table->string('specialization')->nullable();
            $table->string('department');
            $table->string('position')->nullable();

            $table->string('employment_type')->default('full time');

            // employment
            $table->decimal('monthly_salary', 15, 2)->nullable();

            $table->string('status')->default('active');

            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
