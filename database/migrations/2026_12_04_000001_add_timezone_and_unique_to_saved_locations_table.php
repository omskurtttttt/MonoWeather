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
        Schema::table('saved_locations', function (Blueprint $table) {
            $table->string('timezone', 64)->nullable()->after('longitude');
            $table->unique(['user_id', 'latitude', 'longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('saved_locations', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'latitude', 'longitude']);
            $table->dropColumn('timezone');
        });
    }
};
