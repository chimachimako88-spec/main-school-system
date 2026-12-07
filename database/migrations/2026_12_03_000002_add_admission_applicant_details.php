<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('admissions', function (Blueprint $table): void {
            $table->string('state_of_origin', 150)->nullable()->after('place_of_birth');
            $table->string('parent_name', 150)->nullable()->after('relationship');
            $table->string('parent_phone', 30)->nullable()->after('parent_name');
            $table->string('parent_email')->nullable()->after('parent_phone');
            $table->enum('relationship', ['father', 'mother', 'guardian', 'other'])->nullable()->change();
        });
    }

    public function down(): void
    {
        DB::table('admissions')->whereNull('relationship')->update(['relationship' => 'other']);

        Schema::table('admissions', function (Blueprint $table): void {
            $table->enum('relationship', ['father', 'mother', 'guardian', 'other'])->nullable(false)->change();
            $table->dropColumn([
                'state_of_origin',
                'parent_name',
                'parent_phone',
                'parent_email',
            ]);
        });
    }
};
