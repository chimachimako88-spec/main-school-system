<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();

            // Human-readable reference, e.g. EVT-001
            $table->string('event_id')->unique();

            $table->string('title');
            $table->string('category')->index();

            $table->date('event_date')->index();
            $table->time('start_time');
            $table->time('end_time')->nullable();

            $table->string('location');
            $table->text('description')->nullable();
            $table->string('organizer')->nullable();
            $table->string('audience');

            $table->string('status')->default('scheduled')->index();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
