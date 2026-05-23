<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('role_permissions', function (Blueprint $table) {
            // Add the single access column
            $table->boolean('can_access')->default(0)->after('module');

            // Remove the old 4-column system (only if they exist)
            if (Schema::hasColumn('role_permissions', 'can_view')) {
                $table->dropColumn('can_view');
            }
            if (Schema::hasColumn('role_permissions', 'can_create')) {
                $table->dropColumn('can_create');
            }
            if (Schema::hasColumn('role_permissions', 'can_edit')) {
                $table->dropColumn('can_edit');
            }
            if (Schema::hasColumn('role_permissions', 'can_delete')) {
                $table->dropColumn('can_delete');
            }
        });
    }

    public function down(): void
    {
        Schema::table('role_permissions', function (Blueprint $table) {
            $table->dropColumn('can_access');
            $table->boolean('can_view')->default(0);
            $table->boolean('can_create')->default(0);
            $table->boolean('can_edit')->default(0);
            $table->boolean('can_delete')->default(0);
        });
    }
};