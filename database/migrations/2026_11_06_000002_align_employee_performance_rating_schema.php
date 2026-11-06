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
        if (Schema::hasTable('employees') && Schema::hasColumn('employees', 'performance_rating')) {
            // Guarantee decimal(5,2) precision uniformly across all environments
            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE `employees` MODIFY `performance_rating` DECIMAL(5, 2) NULL DEFAULT 4.00");
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('employees') && Schema::hasColumn('employees', 'performance_rating')) {
            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE `employees` MODIFY `performance_rating` DECIMAL(3, 2) NULL DEFAULT 4.00");
            }
        }
    }
};

