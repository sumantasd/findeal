<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('pan_number')->nullable()->unique();
            $table->string('aadhaar_number')->nullable()->unique();
            $table->date('dob')->nullable();
            $table->string('gender')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode', 10)->nullable();
            $table->string('employment_type')->nullable(); // Salaried, Self-Employed, Business, Professional
            $table->decimal('monthly_income', 12, 2)->default(0);
            $table->string('company_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->text('address')->nullable();
            $table->string('status')->default('active');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('employee_code')->unique();
            $table->string('department')->default('Operations');
            $table->string('designation')->default('Loan Officer');
            $table->date('joining_date')->nullable();
            $table->decimal('salary', 12, 2)->default(0);
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('status')->default('active');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('partners', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('partner_code')->unique();
            $table->string('company_name')->nullable();
            $table->string('business_type')->default('Individual DSA');
            $table->string('pan_number')->nullable();
            $table->string('gst_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('ifsc_code')->nullable();
            $table->string('tier')->default('Silver'); // Silver, Gold, Platinum
            $table->decimal('total_earnings', 12, 2)->default(0);
            $table->string('status')->default('active'); // active, pending, suspended
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('partner_kyc', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partner_id')->constrained()->onDelete('cascade');
            $table->string('pan_file')->nullable();
            $table->string('aadhaar_front')->nullable();
            $table->string('aadhaar_back')->nullable();
            $table->string('cancelled_cheque')->nullable();
            $table->string('gst_certificate')->nullable();
            $table->string('verification_status')->default('pending'); // pending, verified, rejected
            $table->text('remarks')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partner_kyc');
        Schema::dropIfExists('partners');
        Schema::dropIfExists('employees');
        Schema::dropIfExists('customers');
    }
};
