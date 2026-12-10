<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('otp_verifications')) {
            Schema::table('otp_verifications', function (Blueprint $table) {
                if (!Schema::hasColumn('otp_verifications', 'resend_count')) {
                    $table->unsignedTinyInteger('resend_count')->default(0)->after('max_attempts');
                }
                if (!Schema::hasColumn('otp_verifications', 'template_id')) {
                    $table->string('template_id', 100)->nullable()->after('gateway');
                }
            });
        }

        if (!Schema::hasTable('partner_agreement_confirmations')) {
            Schema::create('partner_agreement_confirmations', function (Blueprint $table) {
                $table->id();
                $table->foreignId('partner_id')->constrained('partners')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('otp_verification_id')->nullable()->constrained('otp_verifications')->nullOnDelete();
                $table->string('agreement_code', 60);
                $table->string('agreement_version', 30);
                $table->string('verified_phone', 20);
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('confirmed_at');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_agreement_confirmations');

        if (Schema::hasTable('otp_verifications')) {
            Schema::table('otp_verifications', function (Blueprint $table) {
                if (Schema::hasColumn('otp_verifications', 'resend_count')) {
                    $table->dropColumn('resend_count');
                }
                if (Schema::hasColumn('otp_verifications', 'template_id')) {
                    $table->dropColumn('template_id');
                }
            });
        }
    }
};
