<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_logins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamp('logged_in_at')->useCurrent();
            $table->index(['user_id', 'logged_in_at']);
        });

        DB::table('users')
            ->whereNotNull('last_login_at')
            ->orderBy('id')
            ->chunkById(500, function ($users): void {
                DB::table('user_logins')->insert(
                    $users->map(fn ($user) => [
                        'user_id' => $user->id,
                        'logged_in_at' => $user->last_login_at,
                    ])->all()
                );
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_logins');
    }
};
