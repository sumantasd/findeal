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
                $table->string('partner_code')->nullable()->change();
                if (!Schema::hasColumn('partners', 'franchise_status')) {
                    $table->string('franchise_status', 50)->default('approved')->after('status');
                }
                if (!Schema::hasColumn('partners', 'applicant_category')) {
                    $table->string('applicant_category', 80)->nullable()->after('business_type');
                }
                if (!Schema::hasColumn('partners', 'partner_code_activated_at')) {
                    $table->timestamp('partner_code_activated_at')->nullable()->after('franchise_status');
                }
                if (!Schema::hasColumn('partners', 'activated_by')) {
                    $table->foreignId('activated_by')->nullable()->after('partner_code_activated_at')->constrained('users')->nullOnDelete();
                }
            });
        }

        if (!Schema::hasTable('partner_franchise_applications')) {
            Schema::create('partner_franchise_applications', function (Blueprint $table) {
                $table->id();
                $table->string('application_no', 50)->unique();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('partner_id')->nullable()->constrained('partners')->nullOnDelete();
                $table->string('applicant_category', 80);

                // Personal Information
                $table->string('full_name');
                $table->string('father_name')->nullable();
                $table->date('dob')->nullable();
                $table->string('gender', 20)->nullable();
                $table->string('phone', 20)->index();
                $table->string('alternate_phone', 20)->nullable();
                $table->string('email')->nullable();

                // Residential Address
                $table->text('residential_address')->nullable();
                $table->string('state', 100)->nullable()->index();
                $table->string('district', 100)->nullable()->index();
                $table->string('block', 100)->nullable();
                $table->string('gram_panchayat', 100)->nullable();
                $table->string('village_town', 120)->nullable();
                $table->string('pincode', 10)->nullable();

                // Business Information
                $table->string('business_name')->nullable();
                $table->text('business_address')->nullable();
                $table->string('pan_number', 20)->nullable();
                $table->string('aadhaar_number', 20)->nullable();

                // KYC Documents (private disk paths)
                $table->string('pan_doc_path')->nullable();
                $table->string('aadhaar_doc_path')->nullable();
                $table->string('selfie_doc_path')->nullable();
                $table->string('bank_proof_doc_path')->nullable();
                $table->string('trade_license_doc_path')->nullable();
                $table->string('kyc_status', 40)->default('Pending')->index();

                // Agreement Acceptance
                $table->foreignId('agreement_confirmation_id')->nullable()->constrained('partner_agreement_confirmations')->nullOnDelete();
                $table->string('agreement_status', 40)->default('Pending');
                $table->string('agreement_version', 30)->nullable();
                $table->longText('agreement_snapshot')->nullable();

                // Payment & Application Lifecycle
                $table->string('payment_status', 40)->default('Pending')->index();
                $table->string('application_status', 50)->default('Draft')->index();
                $table->string('partner_code', 40)->nullable();
                $table->timestamp('partner_code_activated_at')->nullable();
                $table->foreignId('activated_by')->nullable()->constrained('users')->nullOnDelete();

                $table->text('admin_remarks')->nullable();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->timestamp('submitted_at')->nullable();
                $table->unsignedTinyInteger('current_step')->default(1);
                $table->string('session_token', 64)->nullable()->index();
                $table->softDeletes();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('partner_franchise_payments')) {
            Schema::create('partner_franchise_payments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('franchise_application_id')->constrained('partner_franchise_applications')->cascadeOnDelete();
                $table->foreignId('partner_id')->nullable()->constrained('partners')->nullOnDelete();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('purpose', 100)->default('Franchise Fee');
                $table->string('receipt_no', 60)->unique();
                $table->string('razorpay_order_id', 100)->unique();
                $table->string('razorpay_payment_id', 100)->nullable()->unique();
                $table->string('razorpay_signature')->nullable();
                $table->decimal('base_amount', 12, 2);
                $table->decimal('gst_rate', 5, 2);
                $table->decimal('gst_amount', 12, 2);
                $table->decimal('total_amount', 12, 2);
                $table->string('currency', 10)->default('INR');
                $table->string('status', 30)->default('created')->index(); // created, pending, successful, failed, refunded
                $table->string('webhook_event_id', 120)->nullable();
                $table->json('gateway_payload')->nullable();
                $table->string('refund_status', 30)->default('none'); // none, initiated, processed, failed
                $table->string('refund_reference', 120)->nullable();
                $table->decimal('refund_amount', 12, 2)->nullable();
                $table->foreignId('refunded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('refunded_at')->nullable();
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_franchise_payments');
        Schema::dropIfExists('partner_franchise_applications');

        if (Schema::hasTable('partners')) {
            Schema::table('partners', function (Blueprint $table) {
                $table->dropForeign(['activated_by']);
                $table->dropColumn(['franchise_status', 'applicant_category', 'partner_code_activated_at', 'activated_by']);
            });
        }
    }
};
