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
        if (! Schema::hasTable('teachers')) {
            return;
        }

        if (! Schema::hasColumn('teachers', 'staff_id')) {
            Schema::table('teachers', function (Blueprint $table): void {
                $table->foreignId('staff_id')
                    ->nullable()
                    ->constrained('staffs')
                    ->nullOnDelete();
            });

            return;
        }

        $staffColumn = collect(Schema::getColumns('teachers'))
            ->firstWhere('name', 'staff_id');
        $foreignKeys = collect(Schema::getForeignKeys('teachers'))
            ->filter(fn (array $foreignKey): bool => in_array('staff_id', $foreignKey['columns'], true));
        $staffForeignKey = $foreignKeys->first(
            fn (array $foreignKey): bool => ($foreignKey['foreign_table'] ?? null) === 'staffs'
                && ($foreignKey['foreign_columns'] ?? []) === ['id']
                && strtolower((string) ($foreignKey['on_delete'] ?? '')) === 'set null'
        );

        if (
            ($staffColumn['nullable'] ?? false)
            && in_array(strtolower((string) ($staffColumn['type_name'] ?? '')), ['bigint', 'integer'], true)
            && $staffForeignKey !== null
        ) {
            return;
        }

        if ($foreignKeys->isNotEmpty()) {
            Schema::table('teachers', function (Blueprint $table) use ($foreignKeys): void {
                foreach ($foreignKeys as $foreignKey) {
                    $table->dropForeign($foreignKey['name']);
                }
            });
        }

        Schema::table('teachers', function (Blueprint $table): void {
            $table->unsignedBigInteger('staff_id')->nullable()->change();
        });

        Schema::table('teachers', function (Blueprint $table): void {
            $table->foreign('staff_id')
                ->references('id')
                ->on('staffs')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The corrected create_teachers_table migration already defines this as nullable.
    }
};
