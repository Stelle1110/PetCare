<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add missing columns to pets table
        if (Schema::hasTable('pets') && !Schema::hasColumn('pets', 'owner_id')) {
            Schema::table('pets', function (Blueprint $table) {
                $table->foreignId('owner_id')->nullable()->after('id')->constrained('pet_owners')->cascadeOnDelete();
                $table->string('pet_name')->after('owner_id');
                $table->string('species')->after('pet_name');
                $table->string('breed')->nullable()->after('species');
                $table->enum('gender', ['Male', 'Female'])->nullable()->after('breed');
                $table->date('birth_date')->nullable()->after('gender');
            });
        }

        // Add missing columns to medical_records table
        if (Schema::hasTable('medical_records') && !Schema::hasColumn('medical_records', 'pet_id')) {
            Schema::table('medical_records', function (Blueprint $table) {
                $table->foreignId('pet_id')->nullable()->after('id')->constrained('pets')->cascadeOnDelete();
                $table->date('visit_date')->nullable()->after('pet_id');
                $table->date('examination_date')->nullable()->after('visit_date');
                $table->string('veterinarian_name')->nullable()->after('examination_date');
                $table->text('complaint')->nullable()->after('veterinarian_name');
                $table->text('diagnosis')->nullable()->after('complaint');
                $table->text('treatment')->nullable()->after('diagnosis');
                $table->text('notes')->nullable()->after('treatment');
            });
        }

        // Add missing columns to boarding_services table
        if (Schema::hasTable('boarding_services') && !Schema::hasColumn('boarding_services', 'pet_id')) {
            Schema::table('boarding_services', function (Blueprint $table) {
                $table->foreignId('pet_id')->nullable()->after('id')->constrained('pets')->cascadeOnDelete();
                $table->date('check_in_date')->nullable()->after('pet_id');
                $table->date('check_out_date')->nullable()->after('check_in_date');
                $table->decimal('boarding_fee', 10, 2)->nullable()->after('check_out_date');
                $table->string('status')->default('Booked')->after('boarding_fee');
                $table->text('notes')->nullable()->after('status');
            });
        }
    }

    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->dropForeign(['owner_id']);
            $table->dropColumn(['owner_id', 'pet_name', 'species', 'breed', 'gender', 'birth_date']);
        });

        Schema::table('medical_records', function (Blueprint $table) {
            $table->dropForeign(['pet_id']);
            $table->dropColumn(['pet_id', 'visit_date', 'examination_date', 'veterinarian_name', 'complaint', 'diagnosis', 'treatment', 'notes']);
        });

        Schema::table('boarding_services', function (Blueprint $table) {
            $table->dropForeign(['pet_id']);
            $table->dropColumn(['pet_id', 'check_in_date', 'check_out_date', 'boarding_fee', 'status', 'notes']);
        });
    }
};
