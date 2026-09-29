<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('loan_applications')->onDelete('cascade');
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('remarks')->nullable();
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('application_notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('loan_applications')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('note');
            $table->boolean('is_internal')->default(true);
            $table->timestamps();
        });

        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lead_id')->nullable()->constrained('leads')->onDelete('cascade');
            $table->foreignId('application_id')->nullable()->constrained('loan_applications')->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->dateTime('follow_up_date');
            $table->string('follow_up_type')->default('Call'); // Call, Email, Meeting, WhatsApp
            $table->text('remarks')->nullable();
            $table->string('status')->default('Pending'); // Pending, Completed, Cancelled
            $table->timestamps();
        });

        Schema::create('sanctions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('loan_applications')->onDelete('cascade');
            $table->foreignId('lender_id')->constrained('lenders')->onDelete('cascade');
            $table->string('sanction_letter_no')->nullable();
            $table->decimal('sanctioned_amount', 12, 2);
            $table->decimal('interest_rate', 5, 2);
            $table->integer('tenure_months');
            $table->date('sanction_date');
            $table->date('valid_till')->nullable();
            $table->string('sanction_letter_path')->nullable();
            $table->string('status')->default('Issued'); // Issued, Accepted, Expired, Revoked
            $table->text('remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('disbursements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('loan_applications')->onDelete('cascade');
            $table->foreignId('sanction_id')->nullable()->constrained('sanctions')->onDelete('set null');
            $table->string('disbursement_no')->unique();
            $table->decimal('disbursed_amount', 12, 2);
            $table->decimal('net_disbursed_amount', 12, 2);
            $table->decimal('deduction_amount', 10, 2)->default(0);
            $table->date('disbursement_date');
            $table->string('reference_no')->nullable();
            $table->string('status')->default('Completed');
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('disbursements');
        Schema::dropIfExists('sanctions');
        Schema::dropIfExists('follow_ups');
        Schema::dropIfExists('application_notes');
        Schema::dropIfExists('application_status_history');
    }
};
