<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cash_ledgers', function (Blueprint $blueprint) {
            // Adds the column to store 'Cash' or 'Online' directly in the ledger
            $blueprint->string('payment_method')->nullable()->after('amount');
        });
    }

    public function down(): void
    {
        Schema::table('cash_ledgers', function (Blueprint $blueprint) {
            $blueprint->dropColumn('payment_method');
        });
    }
};