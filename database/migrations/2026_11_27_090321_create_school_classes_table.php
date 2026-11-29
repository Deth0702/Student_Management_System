<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();

            $table->string('class_name');
            $table->string('grade_level');

            $table->foreignId('classroom_id')
                ->nullable()
                ->constrained('classrooms')
                ->nullOnDelete();

            $table->string('academic_year');

            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->json('days_of_week')->nullable();

            $table->unsignedInteger('max_students')->default(30);

            $table->enum('status', ['Active', 'Inactive'])
                ->default('Active');

            $table->timestamps();
            $table->softDeletes();

            $table->unique(
                ['class_name', 'academic_year'],
                'unique_class_academic_year'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_classes');
    }
};
