<?php

namespace App\Services\Audit;

use App\Models\ActivityLog;
use App\Models\StatusChangeHistory;
use App\Models\Commission;
use App\Models\Payout;
use App\Models\Disbursement;
use App\Models\LoanApplication;
use App\Models\Partner;
use App\Models\User;
use App\Models\DataExport;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditManagementService
{
    /**
     * Get filtered Activity Logs with pagination.
     */
    public function getActivityLogs(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = ActivityLog::with('user')->latest('id');

        // Search text
        if (!empty($filters['search'])) {
            $s = trim($filters['search']);
            $query->where(function ($q) use ($s) {
                $q->where('action', 'like', "%{$s}%")
                  ->orWhere('description', 'like', "%{$s}%")
                  ->orWhere('ip_address', 'like', "%{$s}%")
                  ->orWhereHas('user', function ($uq) use ($s) {
                      $uq->where('name', 'like', "%{$s}%")
                         ->orWhere('email', 'like', "%{$s}%");
                  });
            });
        }

        // Filter by user
        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        // Filter by role
        if (!empty($filters['role'])) {
            $query->whereHas('user', fn($q) => $q->where('role', $filters['role']));
        }

        // Filter by action type
        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        // Filter by module / category
        if (!empty($filters['module'])) {
            $mod = $filters['module'];
            switch ($mod) {
                case 'finance':
                    $query->where(function($q) {
                        $q->where('action', 'like', '%commission%')
                          ->orWhere('action', 'like', '%payout%')
                          ->orWhere('action', 'like', '%disbursement%')
                          ->orWhere('action', 'like', '%tds%')
                          ->orWhere('action', 'like', '%sanction%');
                    });
                    break;
                case 'documents':
                    $query->where(function($q) {
                        $q->where('action', 'like', '%document%')
                          ->orWhere('action', 'like', '%kyc%');
                    });
                    break;
                case 'security':
                    $query->where(function($q) {
                        $q->where('action', 'like', '%login%')
                          ->orWhere('action', 'like', '%password%')
                          ->orWhere('action', 'like', '%role%')
                          ->orWhere('action', 'like', '%session%')
                          ->orWhere('action', 'like', '%security%');
                    });
                    break;
                case 'staff':
                    $query->where(function($q) {
                        $q->where('action', 'like', '%employee%')
                          ->orWhere('action', 'like', '%department%')
                          ->orWhere('action', 'like', '%review%')
                          ->orWhere('action', 'like', '%task%');
                    });
                    break;
                case 'loans':
                    $query->where(function($q) {
                        $q->where('action', 'like', '%application%')
                          ->orWhere('action', 'like', '%lead%');
                    });
                    break;
            }
        }

        // Filter by IP Address
        if (!empty($filters['ip_address'])) {
            $query->where('ip_address', 'like', "%" . trim($filters['ip_address']) . "%");
        }

        // Filter by date range
        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Compute activity statistics.
     */
    public function getActivityStatistics(): array
    {
        $today = now()->toDateString();

        $totalActions = ActivityLog::count();
        $todayActions = ActivityLog::whereDate('created_at', $today)->count();
        $uniqueUsers = ActivityLog::distinct('user_id')->count('user_id');

        $sensitiveCount = ActivityLog::where(function ($q) {
            $q->where('action', 'like', '%payout%')
              ->orWhere('action', 'like', '%commission%')
              ->orWhere('action', 'like', '%tds%')
              ->orWhere('action', 'like', '%role%')
              ->orWhere('action', 'like', '%session%')
              ->orWhere('action', 'like', '%reversal%');
        })->count();

        $securityEventsCount = ActivityLog::where(function ($q) {
            $q->where('action', 'like', '%login%')
              ->orWhere('action', 'like', '%password%')
              ->orWhere('action', 'like', '%session%');
        })->count();

        return [
            'total_actions' => $totalActions,
            'today_actions' => $todayActions,
            'unique_users' => $uniqueUsers,
            'sensitive_actions' => $sensitiveCount,
            'security_events' => $securityEventsCount,
        ];
    }

    /**
     * Get Status Change Trail with filters.
     */
    public function getStatusChangeTrail(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $query = StatusChangeHistory::with('user')->latest('id');

        if (!empty($filters['search'])) {
            $s = trim($filters['search']);
            $query->where(function ($q) use ($s) {
                $q->where('reference_no', 'like', "%{$s}%")
                  ->orWhere('record_id', 'like', "%{$s}%")
                  ->orWhere('change_reason', 'like', "%{$s}%")
                  ->orWhere('new_status', 'like', "%{$s}%")
                  ->orWhere('previous_status', 'like', "%{$s}%");
            });
        }

        if (!empty($filters['module'])) {
            $query->where('module', $filters['module']);
        }

        if (!empty($filters['record_type'])) {
            $query->where('record_type', $filters['record_type']);
        }

        if (!empty($filters['new_status'])) {
            $query->where('new_status', $filters['new_status']);
        }

        if (!empty($filters['changed_by'])) {
            $query->where('changed_by', $filters['changed_by']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Get Financial Audit Log with maker-checker attribution and transaction context.
     */
    public function getFinanceAuditLogs(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $financialActions = [
            'commission_calculated',
            'commission_approved',
            'commission_rejected',
            'payout_processed',
            'payout_rejected',
            'sanction_recorded',
            'disbursement_recorded',
            'disbursement_verified',
            'disbursement_reversed',
            'tds_setting_created',
            'tds_setting_approved',
        ];

        $query = ActivityLog::where(function ($q) use ($financialActions) {
            $q->whereIn('action', $financialActions)
              ->orWhere('description', 'like', '%commission%')
              ->orWhere('description', 'like', '%payout%')
              ->orWhere('description', 'like', '%disbursement%')
              ->orWhere('description', 'like', '%TDS%');
        })->with('user')->latest('id');

        if (!empty($filters['search'])) {
            $s = trim($filters['search']);
            $query->where(function ($q) use ($s) {
                $q->where('description', 'like', "%{$s}%")
                  ->orWhere('action', 'like', "%{$s}%")
                  ->orWhere('entity_id', 'like', "%{$s}%");
            });
        }

        if (!empty($filters['action'])) {
            $query->where('action', $filters['action']);
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        $paginator = $query->paginate($perPage)->withQueryString();

        // Enrich financial context for each log item
        $paginator->getCollection()->transform(function ($log) {
            $context = [
                'reference_id' => null,
                'gross_amount' => null,
                'tds_amount' => null,
                'net_amount' => null,
                'partner_name' => null,
                'application_no' => null,
                'checker' => null,
            ];

            if ($log->entity_type === Commission::class && $log->entity_id) {
                $comm = Commission::with(['application', 'partner.user', 'approver'])->find($log->entity_id);
                if ($comm) {
                    $context['reference_id'] = "COMM-{$comm->id}";
                    $context['gross_amount'] = $comm->gross_commission;
                    $context['tds_amount'] = $comm->tds_amount;
                    $context['net_amount'] = $comm->net_payable;
                    $context['partner_name'] = $comm->partner?->user?->name;
                    $context['application_no'] = $comm->application?->application_no;
                    $context['checker'] = $comm->approver?->name;
                }
            } elseif ($log->entity_type === Payout::class && $log->entity_id) {
                $payout = Payout::with(['partner.user', 'approvedByUser', 'processedByUser'])->find($log->entity_id);
                if ($payout) {
                    $context['reference_id'] = $payout->payout_no ?? "PAY-{$payout->id}";
                    $context['gross_amount'] = $payout->amount;
                    $context['tds_amount'] = $payout->tds_amount;
                    $context['net_amount'] = $payout->net_amount;
                    $context['partner_name'] = $payout->partner?->user?->name;
                    $context['checker'] = $payout->approvedByUser?->name ?? $payout->processedByUser?->name;
                }
            } elseif ($log->entity_type === Disbursement::class && $log->entity_id) {
                $disb = Disbursement::with(['application.partner.user', 'verifier'])->find($log->entity_id);
                if ($disb) {
                    $context['reference_id'] = $disb->reference_no ?? "DISB-{$disb->id}";
                    $context['gross_amount'] = $disb->disbursed_amount;
                    $context['application_no'] = $disb->application?->application_no;
                    $context['partner_name'] = $disb->application?->partner?->user?->name;
                    $context['checker'] = $disb->verifier?->name;
                }
            }

            $log->financial_context = $context;
            return $log;
        });

        return $paginator;
    }

    /**
     * Get Document Access Trail with preview/download/verify breakdown.
     */
    public function getDocumentAccessTrail(array $filters = [], int $perPage = 25): LengthAwarePaginator
    {
        $docActions = [
            'document_previewed',
            'document_downloaded',
            'partner_kyc_previewed',
            'partner_kyc_downloaded',
            'loan_document_verified',
            'loan_document_rejected',
            'loan_document_reupload_requested',
            'document_uploaded',
            'document_deleted',
        ];

        $query = ActivityLog::where(function ($q) use ($docActions) {
            $q->whereIn('action', $docActions)
              ->orWhere('description', 'like', '%document%')
              ->orWhere('description', 'like', '%kyc%');
        })->with('user')->latest('id');

        if (!empty($filters['search'])) {
            $s = trim($filters['search']);
            $query->where(function ($q) use ($s) {
                $q->where('description', 'like', "%{$s}%")
                  ->orWhere('action', 'like', "%{$s}%")
                  ->orWhere('ip_address', 'like', "%{$s}%");
            });
        }

        if (!empty($filters['access_type'])) {
            $type = $filters['access_type'];
            $query->where('action', 'like', "%{$type}%");
        }

        if (!empty($filters['user_id'])) {
            $query->where('user_id', $filters['user_id']);
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    /**
     * Stream CSV Export of Activity Logs with sensitive credential redaction.
     */
    public function exportActivityLogsCsv(array $filters = []): StreamedResponse
    {
        $filename = 'findeal_activity_logs_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($filters) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF"); // UTF-8 BOM
            fputcsv($handle, ['Log ID', 'User Name', 'User Role', 'Action', 'Description', 'IP Address', 'Browser / Agent', 'Entity Type', 'Entity ID', 'Timestamp']);

            // Chunk through logs
            $query = ActivityLog::with('user')->latest('id');
            if (!empty($filters['action'])) $query->where('action', $filters['action']);
            if (!empty($filters['user_id'])) $query->where('user_id', $filters['user_id']);
            if (!empty($filters['date_from'])) $query->whereDate('created_at', '>=', $filters['date_from']);
            if (!empty($filters['date_to'])) $query->whereDate('created_at', '<=', $filters['date_to']);

            $query->chunk(200, function ($logs) use ($handle) {
                foreach ($logs as $l) {
                    // Sanitize description
                    $cleanDesc = preg_replace('/(password|token|secret|otp|key)=[^&\s]+/i', '$1=••••••••', $l->description ?? '');

                    fputcsv($handle, [
                        $l->id,
                        $l->user?->name ?? 'System',
                        $l->user?->role ?? 'N/A',
                        $l->action,
                        $cleanDesc,
                        $l->ip_address ?? '',
                        substr($l->user_agent ?? '', 0, 100),
                        class_basename($l->entity_type ?? ''),
                        $l->entity_id ?? '',
                        $l->created_at ? $l->created_at->format('Y-m-d H:i:s') : '',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Stream CSV Export of Status Change Trail.
     */
    public function exportStatusTrailCsv(array $filters = []): StreamedResponse
    {
        $filename = 'findeal_status_trail_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($filters) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Trail ID', 'Module', 'Record Type', 'Record ID', 'Reference No', 'Previous Status', 'New Status', 'Changed By', 'Role', 'Reason / Remarks', 'Timestamp']);

            $query = StatusChangeHistory::with('user')->latest('id');
            if (!empty($filters['module'])) $query->where('module', $filters['module']);
            if (!empty($filters['record_type'])) $query->where('record_type', $filters['record_type']);

            $query->chunk(200, function ($rows) use ($handle) {
                foreach ($rows as $r) {
                    fputcsv($handle, [
                        $r->id,
                        strtoupper($r->module),
                        $r->record_type,
                        $r->record_id,
                        $r->reference_no ?? ('ID-' . $r->record_id),
                        $r->previous_status ?? 'N/A',
                        $r->new_status,
                        $r->user?->name ?? 'System',
                        $r->user_role ?? 'N/A',
                        $r->change_reason ?? '',
                        $r->created_at ? $r->created_at->format('Y-m-d H:i:s') : '',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Stream CSV Export of Finance Audit Logs.
     */
    public function exportFinanceAuditCsv(array $filters = []): StreamedResponse
    {
        $filename = 'findeal_finance_audit_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($filters) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Log ID', 'Operation Action', 'Description', 'Performed By', 'Checker / Approver', 'Reference ID', 'Gross (₹)', 'TDS (₹)', 'Net (₹)', 'IP Address', 'Timestamp']);

            $logs = $this->getFinanceAuditLogs($filters, 1000);

            foreach ($logs as $l) {
                $ctx = $l->financial_context ?? [];
                fputcsv($handle, [
                    $l->id,
                    strtoupper(str_replace('_', ' ', $l->action)),
                    $l->description ?? '',
                    $l->user?->name ?? 'System',
                    $ctx['checker'] ?? 'N/A',
                    $ctx['reference_id'] ?? "REF-{$l->entity_id}",
                    isset($ctx['gross_amount']) ? number_format($ctx['gross_amount'], 2, '.', '') : '',
                    isset($ctx['tds_amount']) ? number_format($ctx['tds_amount'], 2, '.', '') : '',
                    isset($ctx['net_amount']) ? number_format($ctx['net_amount'], 2, '.', '') : '',
                    $l->ip_address ?? '',
                    $l->created_at ? $l->created_at->format('Y-m-d H:i:s') : '',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    /**
     * Stream CSV Export of Document Access Logs.
     */
    public function exportDocumentAccessCsv(array $filters = []): StreamedResponse
    {
        $filename = 'findeal_document_access_' . date('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($filters) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Log ID', 'Access Event', 'Description', 'Accessed By', 'Role', 'IP Address', 'Browser / Agent', 'Timestamp']);

            $query = ActivityLog::where(function ($q) {
                $q->where('action', 'like', '%document%')
                  ->orWhere('action', 'like', '%kyc%');
            })->with('user')->latest('id');

            $query->chunk(200, function ($logs) use ($handle) {
                foreach ($logs as $l) {
                    fputcsv($handle, [
                        $l->id,
                        strtoupper(str_replace('_', ' ', $l->action)),
                        $l->description ?? '',
                        $l->user?->name ?? 'System',
                        $l->user?->role ?? 'N/A',
                        $l->ip_address ?? '',
                        substr($l->user_agent ?? '', 0, 100),
                        $l->created_at ? $l->created_at->format('Y-m-d H:i:s') : '',
                    ]);
                }
            });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}

