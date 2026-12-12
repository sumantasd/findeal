<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('full_data_reset_logs')) {
            Schema::create('full_data_reset_logs', function (Blueprint $table) {
                $table->id();
                $table->string('operation_uid', 64)->unique();
                $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->json('selected_categories_json');
                $table->json('affected_tables_json')->nullable();
                $table->json('deleted_counts_json')->nullable();
                $table->json('retained_counts_json')->nullable();
                $table->unsignedInteger('deleted_files_count')->default(0);
                $table->foreignId('db_backup_id')->nullable()->constrained('system_backups')->nullOnDelete();
                $table->foreignId('files_backup_id')->nullable()->constrained('system_backups')->nullOnDelete();
                $table->string('status', 30)->default('started');
                $table->text('error_message')->nullable();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('full_data_reset_logs');
    }
};
