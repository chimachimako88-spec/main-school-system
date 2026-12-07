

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
        Schema::create('staffs', function (Blueprint $table) {

            // primary key
            $table->id();

            // user account

            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            //    personal information

            $table->string('photo')->nullable();

            $table->string('first_name');

            $table->string('last_name');

            $table->string('gender');
            $table->date('date_of_birth')->nullable();

            $table->string('country_of_origin')
                ->default('nigeria');

            //   contact information

            $table->string('email')->unique();

            $table->string('phone_number');

            $table->string('alternative_number')
                ->nullable();

            $table->text('address')
                ->nullable();

            $table->string('city');

            $table->string('state');

            // Employment Information

            $table->string('qualification');

            $table->string('specialisition')->nullable();

            $table->string('department')->nullable();

            $table->string('position')->nullable();

            $table->string('employment_type')->default('full time');

            $table->string('status')->default('active');

            // Additional Information

            $table->text('notes')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staffs');
    }
};
