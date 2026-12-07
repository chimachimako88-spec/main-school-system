<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {

            $table->id();

            // User who created the announcement
            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Announcement information
            $table->string('title');

            // all, students, parents, teachers, staff
            $table->string('audience');

            // normal, important, urgent
            $table->string('priority')->default('normal');

            // Announcement dates
            $table->date('publish_date')->nullable();

            $table->date('expiry_date')->nullable();

            // Main announcement content
            $table->text('message');

            // dashboard, email, sms
            $table->json('channels')->nullable();

            // draft, pending, rejected, scheduled, published, expired
            $table->string('status')->default('draft');

            $table->timestamps();

            // Speeds up the active() scope and status filtering
            $table->index(['status', 'publish_date', 'expiry_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
