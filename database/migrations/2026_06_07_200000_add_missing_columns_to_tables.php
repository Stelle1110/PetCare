<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add missing columns to medical_records table
        if (Schema::hasTable('medical_records') && !Schema::hasColumn('medical_records', 'visit_date')) {
            Schema::table('medical_records', function (Blueprint $table) {
                $table->date('visit_date')->nullable()->after('pet_id');
                $table->string('veterinarian_name')->nullable()->after('examination_date');
                $table->text('complaint')->nullable()->after('veterinarian_name');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('medical_records') && Schema::hasColumn('medical_records', 'visit_date')) {
            Schema::table('medical_records', function (Blueprint $table) {
                $table->dropColumn(['visit_date', 'veterinarian_name', 'complaint']);
            });
        }
    }
};
