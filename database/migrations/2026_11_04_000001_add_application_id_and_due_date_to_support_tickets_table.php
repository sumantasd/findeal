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
        Schema::table('support_tickets', function (Blueprint $table) {
            if (!Schema::hasColumn('support_tickets', 'application_id')) {
                $table->foreignId('application_id')->nullable()->after('ticket_no')->constrained('loan_applications')->onDelete('cascade');
            }
            if (!Schema::hasColumn('support_tickets', 'due_date')) {
                $table->date('due_date')->nullable()->after('status');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('support_tickets', function (Blueprint $table) {
            if (Schema::hasColumn('support_tickets', 'application_id')) {
                $table->dropForeign(['application_id']);
                $table->dropColumn('application_id');
            }
            if (Schema::hasColumn('support_tickets', 'due_date')) {
                $table->dropColumn('due_date');
            }
        });
    }
};

