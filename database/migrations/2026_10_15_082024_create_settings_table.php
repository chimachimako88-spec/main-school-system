<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Holds a single row of system-wide settings.
        Schema::create('settings', function (Blueprint $table) {
            $table->id();

            // School information
            $table->string('school_name');
            $table->string('school_code')->nullable();
            $table->string('school_email')->nullable();
            $table->string('school_phone')->nullable();
            $table->string('school_address')->nullable();

            // Current academic year (linked, so it can't drift from academic_years)
            $table->foreignId('academic_year_id')
                ->nullable()
                ->constrained()
                ->cascadeOnUpdate()
                ->nullOnDelete();

            // ISO code, e.g. NGN, USD, GBP
            $table->string('currency', 3)->default('NGN');

            // Email configuration
            $table->string('mail_driver')->default('smtp');
            $table->string('mail_host')->nullable();
            $table->unsignedSmallInteger('mail_port')->default(587);
            $table->string('mail_username')->nullable();

            // Stored encrypted by the model, so it needs room for the ciphertext
            $table->text('mail_password')->nullable();

            $table->string('mail_encryption')->default('tls');

            // Appearance
            $table->string('default_theme')->default('light');
            $table->boolean('compact_sidebar')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
