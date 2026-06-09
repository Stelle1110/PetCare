<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boarding_services', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pet_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->date('check_in_date');
            $table->date('check_out_date');

            $table->decimal('boarding_fee', 10, 2);

            $table->enum('status', [
                'Booked',
                'Checked In',
                'Checked Out',
                'Cancelled'
            ])->default('Booked');

            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boarding_services');
    }
};