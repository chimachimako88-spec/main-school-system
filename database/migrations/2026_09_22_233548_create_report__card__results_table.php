<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('report_card_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('report_card_id')
                ->constrained('report_cards')
                ->cascadeOnDelete();

            $table->foreignId('subject_result_id')
                ->constrained('subject_results')
                ->cascadeOnDelete();

            $table->timestamps();

            $table->unique([
                'report_card_id',
                'subject_result_id',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('report_card_results');
    }
};
