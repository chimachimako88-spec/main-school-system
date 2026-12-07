<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_structures', function (Blueprint $table) {

            $table->id();

            // Example: FS-001
            $table->string('structure_id')->unique();

            // Academic year
            $table->foreignId('academic_year_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Term
            $table->string('term');

            // Class
            $table->foreignId('school_class_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Fee category
            $table->foreignId('fee_category_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Fee amount
            $table->decimal('amount', 12, 2);

            // Active / Inactive
            $table->string('status')->default('active');

            // Optional description
            $table->text('description')->nullable();

            $table->timestamps();

            // Prevent duplicate fee structures
            $table->unique(
                ['academic_year_id', 'term', 'school_class_id', 'fee_category_id'],
                'fee_struct_unique' // 👈 Custom short index name (under 64 chars)
            );

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_structures');
    }
};
