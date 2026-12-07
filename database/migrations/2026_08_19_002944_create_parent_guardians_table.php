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
        Schema::create('parent_guardians', function (Blueprint $table) {

            $table->id();

            // user account
            $table->foreignId('user_id')
                ->unique()
                ->constrained()
                ->cascadeOnUpdate()
                ->cascadeOnDelete();

            // personal information

            $table->string('first_name');

            $table->string('last_name');

            $table->string('gender');

            $table->string('photo')
                ->nullable();

            $table->string('email')->unique();

            $table->string('phone_number');

            $table->string('alternative_number')
                ->nullable();

            $table->string('occupation')
                ->nullable()
                ->default('other');

            $table->string('status')->default('active');

            // personal address

            $table->string('address')
                ->nullable();

            $table->string('city');

            $table->string('state');

            // description

            $table->text('note')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('parent_guardians');
    }
};
