<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('slug', 80)->unique();
            $table->string('name', 100);
            $table->string('base_role', 30);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->foreignId('custom_role_id')
                ->nullable()
                ->after('role')
                ->constrained('roles')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::table('users')->whereNotNull('custom_role_id')->exists()) {
            throw new \RuntimeException(
                'Reassign users before removing custom roles.'
            );
        }

        $customRoleSlugs = DB::table('roles')->pluck('slug');
        if ($customRoleSlugs->isNotEmpty()) {
            DB::table('role_permissions')->whereIn('role', $customRoleSlugs)->delete();
        }

        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('custom_role_id');
        });

        Schema::dropIfExists('roles');
    }
};
