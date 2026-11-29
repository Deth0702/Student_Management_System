<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->string('invoice_number')->unique();

            $table->foreignId('student_id')
                ->constrained('students')
                ->restrictOnDelete();

            $table->decimal('amount', 10, 2);
            $table->string('payment_type');
            $table->date('payment_date')->nullable();

            $table->enum('payment_method', [
                'Cash',
                'Bank Transfer',
                'Card',
                'Other'
            ])->default('Cash');

            $table->enum('status', [
                'Paid',
                'Pending',
                'Cancelled'
            ])->default('Pending');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
