<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('booking_code', 30)->unique();

            $table->dateTime('booked_at');

            $table->decimal('total_amount', 12, 2)->default(0);

            $table->string('booking_status', 20)->default('pending');

            $table->string('payment_status', 20)->default('unpaid');

            $table->string('payment_method', 30)->nullable();

            $table->dateTime('expires_at')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'booked_at']);
            $table->index('booking_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};