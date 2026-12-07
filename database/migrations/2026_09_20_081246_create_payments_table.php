<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {

            $table->id();

            // Example: PAY-2026-12345
            $table->string('reference')->unique();

            // Student who made the payment
            $table->foreignId('student_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Invoice being paid
            // Nullable because a payment may be recorded without an invoice
            $table->foreignId('invoice_id')
                ->nullable()
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Payment amount
            $table->decimal('amount', 12, 2);

            // Date payment was made
            $table->date('payment_date');

            // How the payment was made
            $table->string('payment_method');

            // Payment description/note
            $table->text('description')->nullable();

            // Payment status
            $table->string('status')->default('completed');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
