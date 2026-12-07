<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table): void {
            $table->date('date_of_birth')->nullable()->change();
            $table->string('place_of_birth', 150)->nullable()->change();
        });

        if (! Schema::hasColumn('parent_guardians', 'date_of_birth')) {
            Schema::table('parent_guardians', function (Blueprint $table): void {
                $table->date('date_of_birth')->nullable()->after('gender');
            });
        }
    }

    public function down(): void
    {
        $hasNullBirthDates = DB::table('students')
            ->whereNull('date_of_birth')
            ->exists();
        $hasNullBirthPlaces = DB::table('students')
            ->whereNull('place_of_birth')
            ->exists();
        $hasInvalidBirthPlaces = DB::table('students')
            ->whereNotNull('place_of_birth')
            ->pluck('place_of_birth')
            ->contains(fn ($place): bool => ! $this->isDate($place));
        $hasParentBirthDates = Schema::hasColumn('parent_guardians', 'date_of_birth')
            && DB::table('parent_guardians')
                ->whereNotNull('date_of_birth')
                ->exists();

        if (
            $hasNullBirthDates
            || $hasNullBirthPlaces
            || $hasInvalidBirthPlaces
            || $hasParentBirthDates
        ) {
            throw new \RuntimeException(
                'Birth fields cannot be safely reverted after nullable or free-text values have been saved.'
            );
        }

        if (Schema::hasColumn('parent_guardians', 'date_of_birth')) {
            Schema::table('parent_guardians', function (Blueprint $table): void {
                $table->dropColumn('date_of_birth');
            });
        }

        Schema::table('students', function (Blueprint $table): void {
            $table->date('date_of_birth')->nullable(false)->change();
            $table->date('place_of_birth')->nullable(false)->change();
        });
    }

    private function isDate(mixed $value): bool
    {
        if (! is_string($value)) {
            return false;
        }

        $date = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);

        return $date !== false && $date->format('Y-m-d') === $value;
    }
};
