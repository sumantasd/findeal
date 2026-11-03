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
        if (Schema::hasTable('loan_applications') && !Schema::hasColumn('loan_applications', 'loan_details')) {
            Schema::table('loan_applications', function (Blueprint $table) {
                $table->json('loan_details')->nullable()->after('remarks');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('loan_applications') && Schema::hasColumn('loan_applications', 'loan_details')) {
            Schema::table('loan_applications', function (Blueprint $table) {
                $table->dropColumn('loan_details');
            });
        }
    }
};

