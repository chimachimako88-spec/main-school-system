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
        Schema::create('accountants', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // personal information

            $table->string('first_name');

            $table->string('last_name');

            $table->string('gender');

            $table->string('photo')->nullable();

            $table->date('date_of_birth');

            $table->string('country_of_origin')->default('nigeria');

            // contact and address

            $table->string('email')->unique();

            $table->string('phone_number');

            $table->string('alt_number')->nullable();

            $table->string('address')
                ->nullable();

            $table->string('city');

            $table->string('state');

            // employment information

            $table->string('qualification');

            $table->string('specialization')->nullable();

            $table->string('department')->nullable();

            $table->string('position')->nullable();

            $table->string('status')->default('active');

            // accountant security

            $table->text('note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accountants');
    }
};
