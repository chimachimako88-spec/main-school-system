<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financial_reports', function (Blueprint $table): void {
            $table->id();

            $table->string('title');
            $table->string('report_type');

            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->restrictOnDelete();

            $table->date('start_date');
            $table->date('end_date');

            $table->string('status')->default('draft');
            $table->string('currency', 3)->default('NGN');

            $table->decimal('total_income', 15, 2)->default(0);
            $table->decimal('total_expenses', 15, 2)->default(0);
            $table->decimal('outstanding_fees', 15, 2)->default(0);

            $table->unsignedInteger('invoice_count')->default(0);

            $table->decimal('net_balance', 15, 2)->default(0);

            $table->text('summary')->nullable();
            $table->text('notes')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index(['academic_year_id', 'start_date', 'end_date']);
            $table->index('status');
            $table->index('report_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('financial_reports');
    }
};
