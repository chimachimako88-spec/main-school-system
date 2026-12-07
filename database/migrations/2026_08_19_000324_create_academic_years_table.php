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
        Schema::create('academic_years', function (Blueprint $table) {

            $table->id();

            // academic year

            $table->string('name')->unique();

            $table->string('status')->default('active');

            $table->date('start_date');

            $table->date('end_date');

            $table->text('description')
                ->nullable();

            $table->boolean('is_current')
                ->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_years');
    }
};
