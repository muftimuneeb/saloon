<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Get all current index names from the table
        $indexes = Schema::getIndexes('role_permissions');
        $indexNames = array_column($indexes, 'name');

        Schema::table('role_permissions', function (Blueprint $table) use ($indexNames) {
            // 2. Only drop the old index IF IT ACTUALLY EXISTS by name
            if (in_array('role_permissions_role_id_module_unique', $indexNames)) {
                $table->dropUnique('role_permissions_role_id_module_unique');
            }

            // 3. Only create the new one if it doesn't exist yet
            // (Your Tinker showed it already exists as 'role_permissions_staff_id_module_unique')
            if (!in_array('staff_module_unique', $indexNames) && 
                !in_array('role_permissions_staff_id_module_unique', $indexNames)) {
                $table->unique(['staff_id', 'module'], 'staff_module_unique');
            }
        });
    }

    public function down(): void
    {
        // No action needed for down
    }
};