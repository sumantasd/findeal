<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('partners')) {
            Schema::table('partners', function (Blueprint $table) {
                $table->string('franchise_status', 50)->default('approved')->change();
            });
        }

        if (Schema::hasTable('partner_franchise_applications')) {
            Schema::table('partner_franchise_applications', function (Blueprint $table) {
                $table->string('applicant_category', 80)->nullable()->change();
                if (!Schema::hasColumn('partner_franchise_applications', 'gst_certificate_doc_path')) {
                    $table->string('gst_certificate_doc_path')->nullable()->after('trade_license_doc_path');
                }
                if (!Schema::hasColumn('partner_franchise_applications', 'registration_otp_verification_id')) {
                    $table->unsignedBigInteger('registration_otp_verification_id')->nullable()->after('kyc_status');
                }
                if (!Schema::hasColumn('partner_franchise_applications', 'registration_otp_verified_at')) {
                    $table->timestamp('registration_otp_verified_at')->nullable()->after('registration_otp_verification_id');
                }
                if (!Schema::hasColumn('partner_franchise_applications', 'agreement_email_status')) {
                    $table->string('agreement_email_status', 30)->default('pending')->after('agreement_snapshot');
                }
                if (!Schema::hasColumn('partner_franchise_applications', 'agreement_email_sent_at')) {
                    $table->timestamp('agreement_email_sent_at')->nullable()->after('agreement_email_status');
                }
                if (!Schema::hasColumn('partner_franchise_applications', 'agreement_email_error')) {
                    $table->text('agreement_email_error')->nullable()->after('agreement_email_sent_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('partner_franchise_applications')) {
            Schema::table('partner_franchise_applications', function (Blueprint $table) {
                $cols = [
                    'gst_certificate_doc_path',
                    'registration_otp_verification_id',
                    'registration_otp_verified_at',
                    'agreement_email_status',
                    'agreement_email_sent_at',
                    'agreement_email_error',
                ];
                foreach ($cols as $col) {
                    if (Schema::hasColumn('partner_franchise_applications', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
