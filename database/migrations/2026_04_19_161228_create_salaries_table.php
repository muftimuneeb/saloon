<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('base_salary_paid', 10, 2);
            $table->decimal('commission_paid', 10, 2);
            $table->decimal('total_paid', 12, 2);
            $table->string('month_year'); // e.g., October 2023
            $table->date('payment_date');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('salaries');
    }
};