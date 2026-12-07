<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_notifications', function (Blueprint $table) {
            // Notification ID
            $table->uuid('id')->primary();

            // Notification class
            $table->string('type');

            // User receiving the notification
            $table->unsignedBigInteger('notifiable_id');
            $table->string('notifiable_type');

            // Notification content
            $table->text('data');

            // Read status
            $table->timestamp('read_at')->nullable();

            // Created and updated timestamps
            $table->timestamps();

            // Index for finding a user's notifications
            $table->index(
                ['notifiable_type', 'notifiable_id'],
                'user_notifications_notifiable_index'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_notifications');
    }
};
