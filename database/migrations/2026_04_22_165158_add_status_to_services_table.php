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
        Schema::table('services', function (Blueprint $table) {
            // 🟢 Adds status column: 1 = Active, 0 = Inactive
            // It is placed after the 'price' column for better organization
            $table->integer('status')->default(1)->after('price');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // 🔴 Removes the column if you roll back the migration
            $table->dropColumn('status');
        });
    }
};