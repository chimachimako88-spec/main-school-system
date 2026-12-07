<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->text('data')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->unsignedBigInteger('notifiable_id')->nullable()->index();
            $table->string('notifiable_type')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn([
                'data',
                'read_at',
                'notifiable_id',
                'notifiable_type',
            ]);
        });
    }
};
