<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {

            $table->id();

            // Example: EXP-001
            $table->string('expense_no')->unique();

            // Expense title
            $table->string('title');

            // Expense category
            $table->foreignId('expense_category_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Expense amount
            $table->decimal('amount', 12, 2);

            // Date expense was recorded
            $table->date('expense_date');

            // Vendor or person paid
            $table->string('vendor');

            // Payment method
            $table->string('payment_method');

            // Payment status
            $table->string('status')->default('pending');

            // Receipt/transaction reference
            $table->string('reference')->nullable();

            // Additional information
            $table->text('description')->nullable();

            // User who recorded the expense
            $table->foreignId('recorded_by')
                ->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
