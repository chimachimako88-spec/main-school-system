<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_activities', function (Blueprint $table): void {
            $table->index(['accessed_at', 'user_id'], 'user_activities_accessed_user_index');
        });
    }

    public function down(): void
    {
        Schema::table('user_activities', function (Blueprint $table): void {
            $table->dropIndex('user_activities_accessed_user_index');
        });
    }
};
