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
        Schema::create('leaves', function (Blueprint $table) {
            $table->id();

            // Staff member
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // Leave information
            $table->string('leave_type');

            $table->date('start_date');

            $table->date('end_date');

            $table->unsignedInteger('days');

            $table->string('priority')->default('medium');

            $table->string('status')->default('pending');

            // Reason and additional information
            $table->text('reason');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leaves');
    }
};
