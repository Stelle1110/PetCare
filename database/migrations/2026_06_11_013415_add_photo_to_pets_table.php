<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->string('photo')->nullable()->after('birth_date');
            $table->text('notes')->nullable()->after('photo');
            $table->decimal('weight', 5, 2)->nullable()->after('notes'); // kg
            $table->string('color')->nullable()->after('weight');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pets', function (Blueprint $table) {
            $table->dropColumn(['photo', 'notes', 'weight', 'color']);
        });
    }
};
