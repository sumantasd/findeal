<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('system_backups')) {
            Schema::table('system_backups', function (Blueprint $table) {
                if (!Schema::hasColumn('system_backups', 'checksum_sha256')) {
                    $table->string('checksum_sha256', 64)->nullable()->after('file_size_bytes');
                }
                if (!Schema::hasColumn('system_backups', 'manifest_json')) {
                    $table->json('manifest_json')->nullable()->after('verification_notes');
                }
                if (!Schema::hasColumn('system_backups', 'excluded_items_json')) {
                    $table->json('excluded_items_json')->nullable()->after('manifest_json');
                }
                if (!Schema::hasColumn('system_backups', 'notes')) {
                    $table->text('notes')->nullable()->after('excluded_items_json');
                }
            });
        }

        if (!Schema::hasTable('backup_restore_logs')) {
            Schema::create('backup_restore_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('backup_id')->nullable()->constrained('system_backups')->nullOnDelete();
                $table->string('restore_type', 40);
                $table->foreignId('pre_restore_backup_id')->nullable()->constrained('system_backups')->nullOnDelete();
                $table->string('status', 40)->default('started');
                $table->text('summary')->nullable();
                $table->text('error_message')->nullable();
                $table->foreignId('performed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('started_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('backup_restore_logs');

        if (Schema::hasTable('system_backups')) {
            Schema::table('system_backups', function (Blueprint $table) {
                foreach (['checksum_sha256', 'manifest_json', 'excluded_items_json', 'notes'] as $col) {
                    if (Schema::hasColumn('system_backups', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
