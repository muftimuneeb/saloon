<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('staff'); // admin or staff
            $table->decimal('commission_percentage', 5, 2)->default(0);
            $table->decimal('base_salary', 10, 2)->default(0);
        });
    }

    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'commission_percentage', 'base_salary']);
        });
    }
};