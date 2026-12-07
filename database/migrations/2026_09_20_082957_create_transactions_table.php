<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {

            $table->id();

            // Example: TXN-2026-00125
            $table->string('transaction_id')->unique();

            // Student associated with the transaction
            $table->foreignId('student_id')
                ->nullable()
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Related invoice, if applicable
            $table->foreignId('invoice_id')
                ->nullable()
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Related payment, if this transaction came from a payment
            $table->foreignId('payment_id')
                ->nullable()
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Transaction description
            $table->string('description');

            // Credit or Debit
            $table->string('type');

            // Transaction amount
            $table->decimal('amount', 12, 2);

            // Payment/transaction method
            $table->string('method');

            // Date of transaction
            $table->date('transaction_date');

            // Transaction status
            $table->string('status')->default('pending');

            // Additional information
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
