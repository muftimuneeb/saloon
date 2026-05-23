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
    Schema::create('payments', function (Blueprint $table) {
        $table->id();
        $table->foreignId('bill_id')->constrained()->onDelete('cascade');
        $table->foreignId('customer_id')->constrained()->onDelete('cascade');
        $table->decimal('amount_paid', 12, 2);
        $table->string('payment_method'); // Cash, Card, etc.
        $table->date('payment_date');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
