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
        Schema::table('users', function (Blueprint $table) {
            $table->string('property_name')->nullable()->after('name');
            $table->integer('total_rooms_capacity')->default(0)->after('property_name');
            $table->integer('total_beds_capacity')->default(0)->after('total_rooms_capacity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['property_name', 'total_rooms_capacity', 'total_beds_capacity']);
        });
    }
};
