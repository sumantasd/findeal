<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('commission_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained('loan_products')->onDelete('cascade');
            $table->foreignId('lender_id')->nullable()->constrained('lenders')->onDelete('cascade');
            $table->decimal('min_amount', 12, 2)->default(0);
            $table->decimal('max_amount', 12, 2)->default(10000000);
            $table->string('commission_type')->default('Percentage'); // Percentage, Flat
            $table->decimal('commission_value', 8, 2); // e.g. 1.5% or Flat amount
            $table->decimal('partner_share_pct', 5, 2)->default(70.00); // Partner gets 70% of commission
            $table->boolean('status')->default(true);
            $table->timestamps();
        });

        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('loan_applications')->onDelete('cascade');
            $table->foreignId('disbursement_id')->nullable()->constrained('disbursements')->onDelete('set null');
            $table->foreignId('partner_id')->nullable()->constrained('partners')->onDelete('set null');
            $table->foreignId('employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->decimal('loan_amount', 12, 2);
            $table->decimal('gross_commission', 12, 2);
            $table->decimal('partner_commission', 12, 2);
            $table->decimal('company_commission', 12, 2);
            $table->string('status')->default('Pending'); // Pending, Approved, Paid, Cancelled
            $table->timestamp('calculated_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->string('payout_no')->unique();
            $table->foreignId('partner_id')->constrained('partners')->onDelete('cascade');
            $table->decimal('amount', 12, 2);
            $table->decimal('tds_amount', 10, 2)->default(0);
            $table->decimal('net_amount', 12, 2);
            $table->string('payment_mode')->default('NEFT'); // NEFT, RTGS, IMPS, UPI
            $table->string('reference_no')->nullable();
            $table->string('status')->default('Pending'); // Pending, Processing, Paid, Rejected
            $table->date('payout_date')->nullable();
            $table->text('remarks')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('incentives', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('metric_type')->default('Disbursement_Volume');
            $table->decimal('target_value', 12, 2);
            $table->decimal('achieved_value', 12, 2);
            $table->decimal('bonus_amount', 10, 2);
            $table->string('status')->default('Eligible'); // Eligible, Approved, Disbursed
            $table->date('payout_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incentives');
        Schema::dropIfExists('payouts');
        Schema::dropIfExists('commissions');
        Schema::dropIfExists('commission_rules');
    }
};
