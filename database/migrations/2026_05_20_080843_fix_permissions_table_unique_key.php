<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('role_permissions', function (Blueprint $table) {
        // Remove the old rule that is causing the crash
        $table->dropUnique('role_permissions_role_id_module_unique');
        
        // Add a new rule: Staff ID + Module must be unique
        // This allows different staff members to have the same role but different permissions
        $table->unique(['staff_id', 'module']);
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
