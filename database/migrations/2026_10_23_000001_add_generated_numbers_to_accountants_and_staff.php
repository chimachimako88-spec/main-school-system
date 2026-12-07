<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('accountants', function (Blueprint $table): void {
            $table->string('accountant_no', 11)->nullable()->unique();
        });

        Schema::table('staffs', function (Blueprint $table): void {
            $table->string('staff_no', 11)->nullable()->unique();
        });

        $this->backfill('accountants', 'accountant_no', 'ACCBJS');
        $this->backfill('staffs', 'staff_no', 'STFBJS');
    }

    public function down(): void
    {
        Schema::table('accountants', function (Blueprint $table): void {
            $table->dropUnique(['accountant_no']);
            $table->dropColumn('accountant_no');
        });

        Schema::table('staffs', function (Blueprint $table): void {
            $table->dropUnique(['staff_no']);
            $table->dropColumn('staff_no');
        });
    }

    private function backfill(string $table, string $column, string $prefix): void
    {
        foreach (DB::table($table)->whereNull($column)->orderBy('id')->pluck('id') as $id) {
            do {
                $number = $prefix.str_pad(
                    (string) random_int(0, 99999),
                    5,
                    '0',
                    STR_PAD_LEFT
                );
            } while (DB::table($table)->where($column, $number)->exists());

            DB::table($table)->where('id', $id)->update([$column => $number]);
        }
    }
};
