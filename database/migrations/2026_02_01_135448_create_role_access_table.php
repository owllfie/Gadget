<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('role_access', function (Blueprint $table) {
            $table->id();
            $table->integer('role');
            $table->string('feature');
            $table->timestamps();
        });

        // Seed default permissions
        $permissions = [
            1 => ['Transaction'],
            2 => ['Order'],
            3 => ['User', 'Report', 'Order'],
            4 => ['Report'],
            5 => ['User', 'Report', 'Order', 'Manage Access', 'Activity Log', 'Setting', 'Database'],
        ];

        foreach ($permissions as $role => $features) {
            foreach ($features as $feature) {
                DB::table('role_access')->insert([
                    'role' => $role,
                    'feature' => $feature,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_access');
    }
};
