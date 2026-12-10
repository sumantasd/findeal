<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('full_name')->nullable()->change();
            $table->string('email')->nullable()->change();

            if (!Schema::hasColumn('leads', 'tenure_years')) {
                $table->unsignedTinyInteger('tenure_years')->nullable()->after('requested_amount');
            }
            if (!Schema::hasColumn('leads', 'form_payload')) {
                $table->json('form_payload')->nullable()->after('tenure_years');
            }
            if (!Schema::hasColumn('leads', 'customer_id')) {
                $table->foreignId('customer_id')->nullable()->after('employee_id')->constrained('customers')->nullOnDelete();
            }
            if (!Schema::hasColumn('leads', 'loan_application_id')) {
                $table->foreignId('loan_application_id')->nullable()->after('customer_id')->constrained('loan_applications')->nullOnDelete();
            }
            if (!Schema::hasColumn('leads', 'auth_status')) {
                $table->string('auth_status', 40)->default('pending_auth')->after('status');
            }
            if (!Schema::hasColumn('leads', 'claim_token')) {
                $table->string('claim_token', 64)->nullable()->index()->after('auth_status');
            }
            if (!Schema::hasColumn('leads', 'claim_expires_at')) {
                $table->timestamp('claim_expires_at')->nullable()->after('claim_token');
            }
            if (!Schema::hasColumn('leads', 'submitted_at')) {
                $table->timestamp('submitted_at')->nullable()->after('claim_expires_at');
            }
            if (!Schema::hasColumn('leads', 'associated_at')) {
                $table->timestamp('associated_at')->nullable()->after('submitted_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropForeign(['loan_application_id']);
            $table->dropColumn([
                'tenure_years',
                'form_payload',
                'customer_id',
                'loan_application_id',
                'auth_status',
                'claim_token',
                'claim_expires_at',
                'submitted_at',
                'associated_at',
            ]);
        });
    }
};
