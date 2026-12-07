<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('role_permissions', function (Blueprint $table): void {
            $table->string('role', 80)->change();
        });
    }

    public function down(): void
    {
        if (DB::table('role_permissions')->whereRaw('length(role) > 30')->exists()) {
            throw new \RuntimeException(
                'Cannot reduce the role key length while longer custom role grants exist.'
            );
        }

        Schema::table('role_permissions', function (Blueprint $table): void {
            $table->string('role', 30)->change();
        });
    }
};
