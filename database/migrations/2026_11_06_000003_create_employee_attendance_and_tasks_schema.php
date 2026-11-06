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
        // 1. EMPLOYEE ATTENDANCES TABLE
        if (!Schema::hasTable('employee_attendances')) {
            Schema::create('employee_attendances', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->date('date')->index();
                $table->dateTime('check_in_at')->nullable();
                $table->dateTime('check_out_at')->nullable();
                $table->decimal('total_hours', 5, 2)->default(0.00);
                $table->string('status', 30)->default('Present'); // Present, Late, Half Day, Completed, On Leave
                $table->string('check_in_ip', 45)->nullable();
                $table->string('check_out_ip', 45)->nullable();
                $table->text('work_summary')->nullable();
                $table->timestamps();

                $table->unique(['employee_id', 'date'], 'emp_attendance_emp_date_unique');
            });
        }

        // 2. EMPLOYEE TASKS TABLE
        if (!Schema::hasTable('employee_tasks')) {
            Schema::create('employee_tasks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('employee_id')->index();
                $table->unsignedBigInteger('user_id')->index();
                $table->string('title');
                $table->text('description')->nullable();
                $table->string('task_type', 50)->default('General'); // Verification, Follow-up, Underwriting, Documentation, Customer Contact, General
                $table->string('priority', 20)->default('Medium'); // High, Medium, Normal, Low
                $table->date('due_date')->nullable()->index();
                $table->string('status', 30)->default('Pending'); // Pending, In Progress, Completed, Cancelled
                $table->unsignedBigInteger('lead_id')->nullable()->index();
                $table->unsignedBigInteger('application_id')->nullable()->index();
                $table->unsignedBigInteger('assigned_by')->nullable();
                $table->dateTime('completed_at')->nullable();
                $table->text('completion_remarks')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_tasks');
        Schema::dropIfExists('employee_attendances');
    }
};

