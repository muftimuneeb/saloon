<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_ledgers', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->enum('type', ['in', 'out']); 
            $table->string('category');          
            $table->decimal('amount', 12, 2);
            $table->decimal('running_balance', 12, 2); 
            $table->string('description')->nullable();
            $table->unsignedBigInteger('reference_id')->nullable(); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_ledgers');
    }
};