<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('lead_code')->unique();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone');
            $table->string('city')->nullable();
            $table->string('employment_type')->nullable();
            $table->decimal('monthly_income', 12, 2)->default(0);
            $table->foreignId('loan_category_id')->nullable()->constrained('loan_categories')->onDelete('set null');
            $table->decimal('requested_amount', 12, 2)->default(0);
            $table->string('source')->default('Website'); // Website, Partner, Direct, Referral
            $table->foreignId('partner_id')->nullable()->constrained('partners')->onDelete('set null');
            $table->foreignId('employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->string('status')->default('New'); // New, Contacted, Qualified, Converted, Rejected
            $table->text('remarks')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->string('application_no')->unique();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('partner_id')->nullable()->constrained('partners')->onDelete('set null');
            $table->foreignId('employee_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->foreignId('category_id')->constrained('loan_categories')->onDelete('cascade');
            $table->foreignId('product_id')->nullable()->constrained('loan_products')->onDelete('set null');
            $table->foreignId('lender_id')->nullable()->constrained('lenders')->onDelete('set null');
            $table->decimal('requested_amount', 12, 2);
            $table->decimal('sanctioned_amount', 12, 2)->default(0);
            $table->decimal('disbursed_amount', 12, 2)->default(0);
            $table->decimal('interest_rate', 5, 2)->nullable();
            $table->integer('tenure_months')->nullable();
            $table->decimal('processing_fee', 10, 2)->default(0);
            $table->string('status')->default('Submitted'); // Submitted, Verification, Underwriting, Sanctioned, Disbursed, Rejected, Cancelled
            $table->text('remarks')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('sanctioned_at')->nullable();
            $table->timestamp('disbursed_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('loan_applications')->onDelete('cascade');
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('document_type'); // PAN, Aadhaar, Salary Slip, Bank Statement, ITR, Property Document
            $table->string('document_name');
            $table->string('file_path');
            $table->bigInteger('file_size')->default(0);
            $table->string('mime_type')->nullable();
            $table->string('verification_status')->default('Pending'); // Pending, Approved, Rejected
            $table->text('rejection_reason')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('customer_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('document_type');
            $table->string('document_name');
            $table->string('file_path');
            $table->string('status')->default('active');
            $table->timestamps();
        });

        Schema::create('kyc_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('pan_status')->default('pending');
            $table->string('aadhaar_status')->default('pending');
            $table->integer('cibil_score')->nullable();
            $table->timestamp('verification_date')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kyc_records');
        Schema::dropIfExists('customer_documents');
        Schema::dropIfExists('application_documents');
        Schema::dropIfExists('loan_applications');
        Schema::dropIfExists('leads');
    }
};
