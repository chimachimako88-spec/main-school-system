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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // Notification information
            $table->string('type');

            $table->string('priority')->default('normal');

            $table->string('title', 100);

            $table->text('message');

            // Recipients
            $table->string('recipient');

            // Delivery methods
            $table->boolean('in_app')->default(true);

            $table->boolean('email_delivery')->default(false);

            $table->boolean('sms_delivery')->default(false);

            // Notification status
            $table->string('status')->default('draft');

            // When the notification was sent
            $table->timestamp('sent_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
