<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_categories', function (Blueprint $table) {

            $table->id();

            // Example: FEE-001
            $table->string('category_no')->unique();

            // Example: Tuition Fee
            $table->string('name')->unique();

            // Mandatory or Optional
            $table->string('type');

            // One-time, Termly, Annually, Monthly
            $table->string('frequency');

            // Who the fee applies to
            $table->string('applicable_to');

            // Active or Inactive
            $table->string('status')->default('active');

            // Optional description
            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_categories');
    }
};
