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
    Schema::table('bills', function (Blueprint $table) {
        $table->decimal('subtotal', 12, 2)->after('user_id')->default(0);
        $table->enum('discount_type', ['fixed', 'percentage', 'none'])->default('none')->after('subtotal');
        $table->decimal('discount_value', 10, 2)->default(0)->after('discount_type'); // e.g. 10% or $10
        $table->decimal('discount_amount', 12, 2)->default(0)->after('discount_value'); // actual calculated $
        $table->string('invoice_no')->unique()->after('id')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
