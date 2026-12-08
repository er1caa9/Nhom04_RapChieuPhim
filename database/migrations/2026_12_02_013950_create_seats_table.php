<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seats', function (Blueprint $table) {
            $table->id();

            $table->foreignId('room_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('row_label', 5);
            $table->unsignedSmallInteger('seat_number');

            $table->string('seat_type', 20)->default('standard');
            $table->string('status', 20)->default('active');

            $table->timestamps();

            $table->unique([
                'room_id',
                'row_label',
                'seat_number'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seats');
    }
};