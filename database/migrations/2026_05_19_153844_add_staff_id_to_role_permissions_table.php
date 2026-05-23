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
        Schema::table('role_permissions', function (Blueprint $table) {
            // This adds the staff_id column
            // We make it nullable in case you still want to use role-based permissions later
            $table->unsignedBigInteger('staff_id')->nullable()->after('id');
            
            // Optional: Add a foreign key to ensure data integrity
            // $table->foreign('staff_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->dropColumn('staff_id');
        });
    }
};