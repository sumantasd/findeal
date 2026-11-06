<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. DEPARTMENTS TABLE
        if (!Schema::hasTable('departments')) {
            Schema::create('departments', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('code')->unique();
                $table->text('description')->nullable();
                $table->unsignedBigInteger('head_employee_id')->nullable();
                $table->string('status')->default('active'); // active, inactive
                $table->timestamps();
            });

            // Seed standard departments
            $defaultDepts = [
                ['name' => 'Operations', 'code' => 'DEP-OPS', 'description' => 'Core loan processing and daily workflow operations.'],
                ['name' => 'Credit & Underwriting', 'code' => 'DEP-CRD', 'description' => 'Credit assessment, risk analysis, and underwriter sanction.'],
                ['name' => 'Verification & KYC', 'code' => 'DEP-VER', 'description' => 'Document validation, field verification, and KYC compliance.'],
                ['name' => 'Sales & Business Development', 'code' => 'DEP-SLS', 'description' => 'Lead conversion, partner acquisition, and field sales.'],
                ['name' => 'Customer Support & Helpdesk', 'code' => 'DEP-SUP', 'description' => 'Customer assistance, ticketing, and query resolution.'],
                ['name' => 'Finance & Payouts', 'code' => 'DEP-FIN', 'description' => 'Disbursement reconciliation, commissions, and partner payouts.'],
            ];

            foreach ($defaultDepts as $d) {
                DB::table('departments')->insert([
                    'name' => $d['name'],
                    'code' => $d['code'],
                    'description' => $d['description'],
                    'status' => 'active',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // 2. ENHANCE EMPLOYEES TABLE
        if (Schema::hasTable('employees')) {
            Schema::table('employees', function (Blueprint $table) {
                if (!Schema::hasColumn('employees', 'department_id')) {
                    $table->unsignedBigInteger('department_id')->nullable()->after('department');
                }
                if (!Schema::hasColumn('employees', 'employment_type')) {
                    $table->string('employment_type')->default('Full-time')->after('designation');
                }
                if (!Schema::hasColumn('employees', 'address')) {
                    $table->text('address')->nullable()->after('employment_type');
                }
                if (!Schema::hasColumn('employees', 'avatar_path')) {
                    $table->string('avatar_path')->nullable()->after('address');
                }
                if (!Schema::hasColumn('employees', 'performance_rating')) {
                    $table->decimal('performance_rating', 3, 2)->nullable()->default(4.00)->after('salary');
                }
                if (!Schema::hasColumn('employees', 'monthly_capacity_tasks')) {
                    $table->integer('monthly_capacity_tasks')->default(30)->after('performance_rating');
                }
            });

            // Backfill department_id based on department string
            $deptMap = DB::table('departments')->pluck('id', 'name')->toArray();
            $employees = DB::table('employees')->get();
            foreach ($employees as $emp) {
                $matchedId = null;
                foreach ($deptMap as $name => $id) {
                    if (stripos($emp->department, $name) !== false || stripos($name, $emp->department) !== false) {
                        $matchedId = $id;
                        break;
                    }
                }
                if (!$matchedId && !empty($deptMap['Operations'])) {
                    $matchedId = $deptMap['Operations'];
                }
                if ($matchedId) {
                    DB::table('employees')->where('id', $emp->id)->update(['department_id' => $matchedId]);
                }
            }
        }

        // 3. PERFORMANCE REVIEWS TABLE
        if (!Schema::hasTable('performance_reviews')) {
            Schema::create('performance_reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id');
                $table->unsignedBigInteger('reviewer_id'); // admin / manager user id
                $table->string('review_period'); // e.g. 2026-Q1, 2026-11
                $table->string('period_type')->default('monthly'); // monthly, quarterly
                $table->decimal('performance_score', 5, 2)->default(0.00); // 0-100 or 1-5
                $table->decimal('target_metric', 14, 2)->default(0.00);
                $table->decimal('achieved_metric', 14, 2)->default(0.00);
                $table->decimal('task_completion_rate', 5, 2)->default(0.00);
                $table->text('manager_feedback')->nullable();
                $table->text('employee_remarks')->nullable();
                $table->text('improvement_notes')->nullable();
                $table->string('status')->default('Draft'); // Draft, Submitted, Approved, Finalized
                $table->unsignedBigInteger('approved_by')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();

                $table->index('employee_id');
                $table->index('reviewer_id');
                $table->index('status');
            });
        }

        // 4. ENHANCE SUPPORT TICKETS AND TICKET MESSAGES
        if (Schema::hasTable('support_tickets')) {
            Schema::table('support_tickets', function (Blueprint $table) {
                if (!Schema::hasColumn('support_tickets', 'resolution_notes')) {
                    $table->text('resolution_notes')->nullable()->after('assigned_employee_id');
                }
                if (!Schema::hasColumn('support_tickets', 'resolved_at')) {
                    $table->timestamp('resolved_at')->nullable()->after('resolution_notes');
                }
                if (!Schema::hasColumn('support_tickets', 'closed_at')) {
                    $table->timestamp('closed_at')->nullable()->after('resolved_at');
                }
            });
        }

        if (Schema::hasTable('ticket_messages')) {
            Schema::table('ticket_messages', function (Blueprint $table) {
                if (!Schema::hasColumn('ticket_messages', 'is_internal')) {
                    $table->boolean('is_internal')->default(false)->after('attachment_path');
                }
            });
        }

        // 5. SYSTEM NOTIFICATIONS TABLE
        if (!Schema::hasTable('system_notifications')) {
            Schema::create('system_notifications', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->text('message');
                $table->string('type')->default('info'); // info, success, warning, alert
                $table->string('priority')->default('normal'); // low, normal, high, urgent
                $table->string('target_audience')->default('all_users'); // all_customers, all_partners, selected_partners, staff, selected_users
                $table->json('channels')->nullable(); // ["in_app", "email", "sms"]
                $table->timestamp('scheduled_at')->nullable();
                $table->string('status')->default('Draft'); // Draft, Scheduled, Sent, Cancelled
                $table->string('in_app_delivery_status')->default('pending'); // pending, sent, failed
                $table->string('sms_delivery_status')->default('not_requested'); // not_requested, simulated, sent, failed
                $table->string('email_delivery_status')->default('not_requested'); // not_requested, simulated, sent, failed
                $table->unsignedBigInteger('sent_by')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->integer('recipients_count')->default(0);
                $table->timestamps();

                $table->index('status');
                $table->index('target_audience');
            });
        }

        // 6. SYSTEM NOTIFICATION RECIPIENTS (IN-APP TRACKING)
        if (!Schema::hasTable('system_notification_recipients')) {
            Schema::create('system_notification_recipients', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('notification_id');
                $table->unsignedBigInteger('user_id');
                $table->timestamp('read_at')->nullable();
                $table->string('status')->default('unread'); // unread, read
                $table->timestamps();

                $table->index(['notification_id', 'user_id']);
                $table->index('user_id');
            });
        }

        // 7. SMS LOGS TABLE
        if (!Schema::hasTable('sms_logs')) {
            Schema::create('sms_logs', function (Blueprint $table) {
                $table->id();
                $table->string('gateway')->default('smartping');
                $table->string('recipient_phone');
                $table->string('message_type')->default('otp'); // otp, notification, alert
                $table->string('sender_id')->default('FNDEAL');
                $table->string('template_id')->nullable();
                $table->string('status')->default('SIMULATED'); // SIMULATED, DELIVERED_TO_GATEWAY, CONFIG_MISSING, GATEWAY_ERROR, CONNECTION_EXCEPTION
                $table->string('gateway_message_id')->nullable();
                $table->text('error_details')->nullable();
                $table->boolean('is_simulation')->default(true);
                $table->timestamps();

                $table->index('gateway');
                $table->index('status');
                $table->index('recipient_phone');
            });
        }

        // 8. DATA EXPORTS TABLE
        if (!Schema::hasTable('data_exports')) {
            Schema::create('data_exports', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id');
                $table->string('category'); // employees, departments, partners, customers, applications, disbursements, commissions, payouts, tasks, financials
                $table->string('format')->default('csv'); // csv
                $table->json('filters')->nullable();
                $table->string('filename');
                $table->string('file_path')->nullable();
                $table->integer('row_count')->default(0);
                $table->bigInteger('file_size_bytes')->default(0);
                $table->string('status')->default('Completed'); // Completed, Failed
                $table->timestamps();

                $table->index('user_id');
                $table->index('category');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_exports');
        Schema::dropIfExists('sms_logs');
        Schema::dropIfExists('system_notification_recipients');
        Schema::dropIfExists('system_notifications');
        Schema::dropIfExists('performance_reviews');
        Schema::dropIfExists('departments');
    }
};

