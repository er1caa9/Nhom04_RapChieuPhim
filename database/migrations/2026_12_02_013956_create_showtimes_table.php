<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('showtimes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('movie_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('room_id')
                ->constrained()
                ->restrictOnDelete();

            $table->dateTime('start_at');
            $table->dateTime('end_at');

            $table->decimal('base_price', 10, 2);

            $table->string('status', 20)->default('scheduled');

            $table->timestamps();

            $table->index(['room_id', 'start_at']);
            $table->index(['movie_id', 'start_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('showtimes');
    }
};