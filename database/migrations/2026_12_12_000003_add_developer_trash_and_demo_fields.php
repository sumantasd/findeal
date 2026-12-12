<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['users', 'customers', 'partners'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'is_demo')) {
                        $table->boolean('is_demo')->nullable()->default(false)->index();
                    }
                    if (!Schema::hasColumn($tableName, 'trashed_by')) {
                        $table->unsignedBigInteger('trashed_by')->nullable()->index();
                    }
                    if (!Schema::hasColumn($tableName, 'trashed_at')) {
                        $table->timestamp('trashed_at')->nullable()->index();
                    }
                    if (!Schema::hasColumn($tableName, 'trash_reason')) {
                        $table->string('trash_reason', 500)->nullable();
                    }
                    if (!Schema::hasColumn($tableName, 'previous_status')) {
                        $table->string('previous_status', 50)->nullable();
                    }
                    if (!Schema::hasColumn($tableName, 'anonymized_at')) {
                        $table->timestamp('anonymized_at')->nullable();
                    }
                });
            }
        }

        foreach (['loan_applications', 'leads', 'partner_franchise_applications'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (!Schema::hasColumn($tableName, 'is_demo')) {
                        $table->boolean('is_demo')->nullable()->default(false)->index();
                    }
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['users', 'customers', 'partners'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    foreach (['is_demo', 'trashed_by', 'trashed_at', 'trash_reason', 'previous_status', 'anonymized_at'] as $col) {
                        if (Schema::hasColumn($tableName, $col)) {
                            $table->dropColumn($col);
                        }
                    }
                });
            }
        }

        foreach (['loan_applications', 'leads', 'partner_franchise_applications'] as $tableName) {
            if (Schema::hasTable($tableName)) {
                Schema::table($tableName, function (Blueprint $table) use ($tableName) {
                    if (Schema::hasColumn($tableName, 'is_demo')) {
                        $table->dropColumn('is_demo');
                    }
                });
            }
        }
    }
};
