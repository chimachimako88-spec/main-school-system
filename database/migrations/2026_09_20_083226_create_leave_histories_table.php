<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leave_histories', function (Blueprint $table) {
            $table->id();

            // The request this entry belongs to
            $table->foreignId('leave_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Staff member the leave is for
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Who made the change (nullable so history survives account deletion)
            $table->foreignId('performed_by')
                ->nullable()
                ->constrained('users')
                ->cascadeOnUpdate()
                ->nullOnDelete();

            // What happened, e.g. submitted, approved, rejected, cancelled, updated
            $table->string('action');

            // Status before and after, using the same values as leave_requests.status
            $table->string('from_status')->nullable();
            $table->string('to_status');

            // Snapshot of the request at that moment, since requests can be edited later
            $table->string('leave_type');
            $table->date('start_date');
            $table->date('end_date');
            $table->unsignedInteger('days');

            // Reason for the decision or change
            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->index(['leave_id', 'created_at']);
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_histories');
    }
};
