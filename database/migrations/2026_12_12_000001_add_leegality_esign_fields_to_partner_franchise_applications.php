<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('partner_franchise_applications')) {
            Schema::table('partner_franchise_applications', function (Blueprint $table) {
                if (!Schema::hasColumn('partner_franchise_applications', 'esign_provider')) {
                    $table->string('esign_provider', 40)->nullable()->after('agreement_snapshot');
                }
                if (!Schema::hasColumn('partner_franchise_applications', 'esign_document_id')) {
                    $table->string('esign_document_id', 120)->nullable()->index()->after('esign_provider');
                }
                if (!Schema::hasColumn('partner_franchise_applications', 'esign_sign_url')) {
                    $table->text('esign_sign_url')->nullable()->after('esign_document_id');
                }
                if (!Schema::hasColumn('partner_franchise_applications', 'esign_status')) {
                    $table->string('esign_status', 40)->nullable()->after('esign_sign_url');
                }
                if (!Schema::hasColumn('partner_franchise_applications', 'esign_signed_at')) {
                    $table->timestamp('esign_signed_at')->nullable()->after('esign_status');
                }
                if (!Schema::hasColumn('partner_franchise_applications', 'esign_audit_payload')) {
                    $table->json('esign_audit_payload')->nullable()->after('esign_signed_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('partner_franchise_applications')) {
            Schema::table('partner_franchise_applications', function (Blueprint $table) {
                foreach (['esign_provider', 'esign_document_id', 'esign_sign_url', 'esign_status', 'esign_signed_at', 'esign_audit_payload'] as $col) {
                    if (Schema::hasColumn('partner_franchise_applications', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
