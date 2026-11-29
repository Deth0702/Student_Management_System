<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classrooms', function (Blueprint $table) {
            $table->id();

            $table->string('room_number')->unique();
            $table->string('room_name')->nullable();
            $table->unsignedInteger('capacity')->default(30);

            $table->string('building')->nullable();
            $table->string('floor')->nullable();
            $table->text('description')->nullable();

            $table->enum('status', [
                'Available',
                'Occupied',
                'Maintenance'
            ])->default('Available');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classrooms');
    }
};
