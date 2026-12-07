<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fees', function (Blueprint $table) {

            $table->id();

            // Student information
            $table->foreignId('student_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('school_class_id')
                ->constrained()
                ->cascadeOnDelete();

            // Academic information
            $table->foreignId('academic_year_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('term');

            // Fee totals
            $table->decimal('subtotal', 12, 2)->default(0);

            $table->decimal('discount', 12, 2)->default(0);

            $table->decimal('total_amount', 12, 2)->default(0);

            $table->decimal('amount_paid', 12, 2)->default(0);

            $table->decimal('balance', 12, 2)->default(0);

            // Payment status
            $table->string('status')->default('pending');

            // Due date
            $table->date('due_date')->nullable();

            // Additional information
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fees');
    }
};
