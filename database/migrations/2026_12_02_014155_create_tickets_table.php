<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('booking_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('showtime_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('seat_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('ticket_code', 40)->unique();

            $table->decimal('price', 12, 2);

            $table->string('ticket_status', 20)->default('valid');

            $table->dateTime('checked_at')->nullable();

            $table->foreignId('checked_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique([
                'booking_id',
                'showtime_id',
                'seat_id'
            ]);

            $table->index(['showtime_id', 'seat_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};