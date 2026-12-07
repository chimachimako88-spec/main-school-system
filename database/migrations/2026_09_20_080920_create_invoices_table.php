<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {

            $table->id();

            // Example: INV-2026-12345
            $table->string('invoice_number')->unique();

            // Student receiving the invoice
            $table->foreignId('student_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Academic year
            $table->foreignId('academic_year_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // School term
            $table->string('term');

            // Invoice date
            $table->date('invoice_date');

            // Payment due date
            $table->date('due_date');

            // Invoice totals
            $table->decimal('subtotal', 12, 2)->default(0);

            $table->decimal('discount', 12, 2)->default(0);

            $table->decimal('total_amount', 12, 2)->default(0);

            // Optional notes
            $table->text('notes')->nullable();

            // Invoice status
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
