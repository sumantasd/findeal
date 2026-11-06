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
        // 1. DISBURSEMENTS
        Schema::table('disbursements', function (Blueprint $table) {
            if (!Schema::hasColumn('disbursements', 'tranche_no')) {
                $table->integer('tranche_no')->default(1)->after('disbursement_no');
            }
            if (!Schema::hasColumn('disbursements', 'proof_document')) {
                $table->string('proof_document')->nullable()->after('reference_no');
            }
            if (!Schema::hasColumn('disbursements', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('disbursements', 'verified_by')) {
                $table->unsignedBigInteger('verified_by')->nullable()->after('verified_at');
            }
            if (!Schema::hasColumn('disbursements', 'reversal_reason')) {
                $table->text('reversal_reason')->nullable()->after('remarks');
            }
            if (!Schema::hasColumn('disbursements', 'reversed_at')) {
                $table->timestamp('reversed_at')->nullable()->after('reversal_reason');
            }
            if (!Schema::hasColumn('disbursements', 'reversed_by')) {
                $table->unsignedBigInteger('reversed_by')->nullable()->after('reversed_at');
            }
        });

        // 2. LOAN APPLICATIONS
        Schema::table('loan_applications', function (Blueprint $table) {
            if (!Schema::hasColumn('loan_applications', 'disbursement_status')) {
                $table->string('disbursement_status', 50)->default('Not Disbursed')->after('status');
            }
        });

        // 3. COMMISSIONS
        Schema::table('commissions', function (Blueprint $table) {
            if (!Schema::hasColumn('commissions', 'rule_id')) {
                $table->unsignedBigInteger('rule_id')->nullable()->after('disbursement_id');
            }
            if (!Schema::hasColumn('commissions', 'lender_id')) {
                $table->unsignedBigInteger('lender_id')->nullable()->after('rule_id');
            }
            if (!Schema::hasColumn('commissions', 'product_id')) {
                $table->unsignedBigInteger('product_id')->nullable()->after('lender_id');
            }
            if (!Schema::hasColumn('commissions', 'commission_rate')) {
                $table->decimal('commission_rate', 8, 2)->nullable()->after('loan_amount');
            }
            if (!Schema::hasColumn('commissions', 'calculation_basis')) {
                $table->string('calculation_basis', 100)->default('verified_disbursed_amount')->after('commission_rate');
            }
            if (!Schema::hasColumn('commissions', 'tds_rate')) {
                $table->decimal('tds_rate', 5, 2)->default(5.00)->after('company_commission');
            }
            if (!Schema::hasColumn('commissions', 'tds_amount')) {
                $table->decimal('tds_amount', 10, 2)->default(0.00)->after('tds_rate');
            }
            if (!Schema::hasColumn('commissions', 'net_payable')) {
                $table->decimal('net_payable', 12, 2)->nullable()->after('tds_amount');
            }
            if (!Schema::hasColumn('commissions', 'paid_amount')) {
                $table->decimal('paid_amount', 12, 2)->default(0.00)->after('net_payable');
            }
            if (!Schema::hasColumn('commissions', 'calculated_by')) {
                $table->unsignedBigInteger('calculated_by')->nullable()->after('status');
            }
            if (!Schema::hasColumn('commissions', 'approved_by')) {
                $table->unsignedBigInteger('approved_by')->nullable()->after('calculated_by');
            }
            if (!Schema::hasColumn('commissions', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('approved_by');
            }
            if (!Schema::hasColumn('commissions', 'adjustment_reason')) {
                $table->text('adjustment_reason')->nullable()->after('rejection_reason');
            }
        });

        // 4. COMMISSION RULES
        Schema::table('commission_rules', function (Blueprint $table) {
            if (!Schema::hasColumn('commission_rules', 'effective_from')) {
                $table->date('effective_from')->nullable()->after('status');
            }
            if (!Schema::hasColumn('commission_rules', 'effective_to')) {
                $table->date('effective_to')->nullable()->after('effective_from');
            }
            if (!Schema::hasColumn('commission_rules', 'priority')) {
                $table->integer('priority')->default(0)->after('effective_to');
            }
            if (!Schema::hasColumn('commission_rules', 'is_default')) {
                $table->tinyInteger('is_default')->default(0)->after('priority');
            }
            if (!Schema::hasColumn('commission_rules', 'dsa_category')) {
                $table->string('dsa_category', 50)->nullable()->after('is_default');
            }
        });

        // 5. PAYOUTS
        Schema::table('payouts', function (Blueprint $table) {
            if (!Schema::hasColumn('payouts', 'commission_id')) {
                $table->unsignedBigInteger('commission_id')->nullable()->after('partner_id');
            }
            if (!Schema::hasColumn('payouts', 'processed_by')) {
                $table->unsignedBigInteger('processed_by')->nullable()->after('approved_by');
            }
            if (!Schema::hasColumn('payouts', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('remarks');
            }
        });

        // 6. TDS SETTINGS TABLE
        if (!Schema::hasTable('tds_settings')) {
            Schema::create('tds_settings', function (Blueprint $table) {
                $table->id();
                $table->tinyInteger('is_active')->default(0); // Inactive until approved
                $table->string('section', 50)->default('194H');
                $table->decimal('rate_pan_available', 5, 2)->default(5.00); // preserves production 5%
                $table->decimal('rate_pan_unavailable', 5, 2)->default(20.00); // 206AA
                $table->decimal('annual_threshold', 12, 2)->default(15000.00);
                $table->string('payee_category', 100)->default('Individual DSA / Corporate');
                $table->date('effective_from')->nullable();
                $table->text('remarks')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Safe rollback
        Schema::dropIfExists('tds_settings');
    }
};

