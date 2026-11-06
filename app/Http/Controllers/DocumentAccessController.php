<?php

namespace App\Http\Controllers;

use App\Models\CustomerDocument;
use App\Models\ApplicationDocument;
use App\Models\PartnerKyc;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class DocumentAccessController extends Controller
{
    /**
     * Resolve private file path on secure storage, preventing traversal.
     */
    protected function resolveSecureFilePath(string $filePath): ?string
    {
        // 1. Path traversal security check
        if (str_contains($filePath, '..') || str_contains($filePath, "\\..") || str_contains($filePath, "/../")) {
            abort(400, 'Invalid file path traversal detected.');
        }

        // 2. Normalize path
        $cleanPath = ltrim($filePath, '/\\');

        // Check local disk (storage/app/private/)
        if (Storage::disk('local')->exists($cleanPath)) {
            return Storage::disk('local')->path($cleanPath);
        }

        // If path begins with 'private/', check without 'private/' on local disk
        if (str_starts_with($cleanPath, 'private/')) {
            $stripped = substr($cleanPath, 8);
            if (Storage::disk('local')->exists($stripped)) {
                return Storage::disk('local')->path($stripped);
            }
        }

        // Check absolute storage/app path
        $appPath = storage_path('app/' . $cleanPath);
        if (file_exists($appPath)) {
            return $appPath;
        }

        // Check storage/app/private directly
        $privateFullPath = storage_path('app/private/' . $cleanPath);
        if (file_exists($privateFullPath)) {
            return $privateFullPath;
        }

        return null;
    }

    /**
     * Determine proper MIME content type for supported previews.
     */
    protected function determineMimeType(string $fullPath, ?string $declaredMime = null): string
    {
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        $extMap = [
            'pdf' => 'application/pdf',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'doc' => 'application/msword',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'xls' => 'application/vnd.ms-excel',
            'txt' => 'text/plain',
            'csv' => 'text/csv',
        ];

        if (isset($extMap[$ext])) {
            return $extMap[$ext];
        }

        if ($declaredMime && $declaredMime !== 'application/octet-stream') {
            return $declaredMime;
        }

        if (function_exists('mime_content_type') && file_exists($fullPath)) {
            $detected = mime_content_type($fullPath);
            if ($detected) {
                return $detected;
            }
        }

        return 'application/octet-stream';
    }

    /**
     * Authorize user access to Application Document.
     */
    protected function authorizeApplicationDocumentAccess($doc, $user)
    {
        // Admin & Super Admin have full audit access
        if ($user->isAdmin() || $user->isSuperAdmin() || $user->hasRole('admin') || $user->hasRole('super-admin')) {
            return true;
        }

        if ($user->isCustomer() && $user->customer?->id !== $doc->customer_id) {
            abort(403, 'Unauthorized access to application document.');
        }

        if ($user->isPartner() && $doc->application?->partner_id !== $user->partner?->id) {
            abort(403, 'Unauthorized access to partner customer document.');
        }

        if ($user->isEmployee() && $doc->application?->employee_id !== $user->employee?->id) {
            if (!$user->isAdmin()) {
                abort(403, 'Unauthorized access to assigned document.');
            }
        }

        return true;
    }

    /**
     * Download Application Document (Content-Disposition: attachment).
     */
    public function downloadApplicationDocument($id)
    {
        $doc = ApplicationDocument::with('application.customer.user')->findOrFail($id);
        $user = Auth::user();

        $this->authorizeApplicationDocumentAccess($doc, $user);

        $fullPath = $this->resolveSecureFilePath($doc->file_path);
        if (!$fullPath) {
            abort(404, 'File not found on secure storage.');
        }

        $filename = $doc->document_name ?: basename($doc->file_path);

        // Audit Log
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'document_downloaded',
            'description' => "Downloaded document #{$doc->id} ({$doc->document_type}) for application {$doc->application?->application_no}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => ApplicationDocument::class,
            'entity_id' => $doc->id,
        ]);

        return response()->download($fullPath, $filename);
    }

    /**
     * Preview Application Document (Content-Disposition: inline).
     */
    public function previewApplicationDocument($id)
    {
        $doc = ApplicationDocument::with('application.customer.user')->findOrFail($id);
        $user = Auth::user();

        $this->authorizeApplicationDocumentAccess($doc, $user);

        $fullPath = $this->resolveSecureFilePath($doc->file_path);
        if (!$fullPath) {
            return response()->view('errors.document-missing', [
                'document' => $doc,
                'message' => 'The requested document file could not be located in secure storage.'
            ], 404);
        }

        $mime = $this->determineMimeType($fullPath, $doc->mime_type);
        $filename = $doc->document_name ?: basename($doc->file_path);

        // Security check: Never render untrusted SVG or executable files directly inline
        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if (in_array($ext, ['svg', 'html', 'htm', 'php', 'exe', 'sh', 'bat'])) {
            return response()->view('errors.document-unsupported', [
                'document' => $doc,
                'message' => 'Inline execution of this file type is disabled for security reasons. Please download the document.'
            ], 403);
        }

        // For unsupported formats (e.g. DOCX, XLSX), return friendly preview warning view
        if (in_array($ext, ['doc', 'docx', 'xls', 'xlsx', 'zip', 'rar', 'tar', 'gz'])) {
            return response()->view('errors.document-unsupported', [
                'document' => $doc,
                'downloadUrl' => route('documents.application.download', $doc->id),
                'message' => 'Preview is not available for this file format. Please download the document to view it.'
            ]);
        }

        // Log Preview Activity
        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'document_previewed',
            'description' => "Previewed document #{$doc->id} ({$doc->document_type}) for application {$doc->application?->application_no}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => ApplicationDocument::class,
            'entity_id' => $doc->id,
        ]);

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . addslashes($filename) . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
        ]);
    }

    /**
     * Get JSON metadata for Application Document preview modal.
     */
    public function infoApplicationDocument($id)
    {
        $doc = ApplicationDocument::with(['application.customer.user', 'verifier'])->findOrFail($id);
        $user = Auth::user();

        $this->authorizeApplicationDocumentAccess($doc, $user);

        $fullPath = $this->resolveSecureFilePath($doc->file_path);
        $ext = $fullPath ? strtolower(pathinfo($fullPath, PATHINFO_EXTENSION)) : strtolower(pathinfo($doc->file_path, PATHINFO_EXTENSION));
        $mime = $fullPath ? $this->determineMimeType($fullPath, $doc->mime_type) : ($doc->mime_type ?? 'application/octet-stream');

        $previewType = 'unsupported';
        if (in_array($ext, ['pdf'])) {
            $previewType = 'pdf';
        } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            $previewType = 'image';
        }

        $fileSizeFormatted = 'Unknown';
        if ($doc->file_size) {
            $fileSizeFormatted = number_format($doc->file_size / 1024, 1) . ' KB';
        } elseif ($fullPath && file_exists($fullPath)) {
            $fileSizeFormatted = number_format(filesize($fullPath) / 1024, 1) . ' KB';
        }

        return response()->json([
            'id' => $doc->id,
            'document_name' => $doc->document_name ?: basename($doc->file_path),
            'document_type' => $doc->document_type,
            'application_no' => $doc->application?->application_no ?? ('APP-' . $doc->application_id),
            'customer_name' => $doc->application?->customer?->user?->name ?? 'Applicant',
            'uploaded_by' => $doc->application?->partner ? ($doc->application->partner->company_name ?? 'DSA Partner') : 'Applicant Direct',
            'upload_date' => $doc->created_at ? $doc->created_at->format('d M Y, h:i A') : 'N/A',
            'verification_status' => $doc->verification_status,
            'rejection_reason' => $doc->rejection_reason,
            'verifier' => $doc->verifier?->name ?? 'Pending Review',
            'verified_at' => $doc->verified_at ? \Carbon\Carbon::parse($doc->verified_at)->format('d M Y, h:i A') : null,
            'file_extension' => $ext,
            'mime_type' => $mime,
            'file_size' => $fileSizeFormatted,
            'file_exists' => (bool)$fullPath,
            'preview_type' => $previewType,
            'preview_url' => route('documents.application.preview', $doc->id),
            'download_url' => route('documents.application.download', $doc->id),
        ]);
    }

    /**
     * Download Partner KYC Document.
     */
    public function downloadPartnerKycDocument($id, Request $request)
    {
        $kyc = PartnerKyc::with('partner.user')->findOrFail($id);
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isSuperAdmin() && !$user->hasRole('admin') && !$user->hasRole('super-admin')) {
            if ($user->isPartner() && $kyc->partner_id !== $user->partner?->id) {
                abort(403, 'Unauthorized access to partner KYC document.');
            }
        }

        $type = $request->query('type', 'pan_file');
        $validFields = ['pan_file', 'aadhaar_front', 'aadhaar_back', 'cancelled_cheque', 'gst_certificate'];
        if (!in_array($type, $validFields)) {
            abort(400, 'Invalid KYC document type requested.');
        }

        $path = $kyc->$type;
        if (!$path) {
            abort(404, 'No document uploaded for this KYC requirement.');
        }

        $fullPath = $this->resolveSecureFilePath($path);
        if (!$fullPath) {
            abort(404, 'File not found on secure storage.');
        }

        $filename = "{$kyc->partner?->partner_code}_{$type}." . pathinfo($fullPath, PATHINFO_EXTENSION);

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'partner_kyc_downloaded',
            'description' => "Downloaded KYC document {$type} for partner {$kyc->partner?->partner_code}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => PartnerKyc::class,
            'entity_id' => $kyc->id,
        ]);

        return response()->download($fullPath, $filename);
    }

    /**
     * Preview Partner KYC Document (inline).
     */
    public function previewPartnerKycDocument($id, Request $request)
    {
        $kyc = PartnerKyc::with('partner.user')->findOrFail($id);
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isSuperAdmin() && !$user->hasRole('admin') && !$user->hasRole('super-admin')) {
            if ($user->isPartner() && $kyc->partner_id !== $user->partner?->id) {
                abort(403, 'Unauthorized access to partner KYC document.');
            }
        }

        $type = $request->query('type', 'pan_file');
        $validFields = ['pan_file', 'aadhaar_front', 'aadhaar_back', 'cancelled_cheque', 'gst_certificate'];
        if (!in_array($type, $validFields)) {
            abort(400, 'Invalid KYC document type requested.');
        }

        $path = $kyc->$type;
        if (!$path) {
            return response()->view('errors.document-missing', [
                'document' => null,
                'message' => 'No file has been uploaded for this partner KYC field.'
            ], 404);
        }

        $fullPath = $this->resolveSecureFilePath($path);
        if (!$fullPath) {
            return response()->view('errors.document-missing', [
                'document' => null,
                'message' => 'The requested KYC document file could not be located in secure storage.'
            ], 404);
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if (in_array($ext, ['svg', 'html', 'htm', 'php', 'exe', 'sh', 'bat'])) {
            return response()->view('errors.document-unsupported', [
                'document' => null,
                'message' => 'Inline execution of this file type is disabled for security reasons.'
            ], 403);
        }

        if (in_array($ext, ['doc', 'docx', 'xls', 'xlsx', 'zip', 'rar'])) {
            return response()->view('errors.document-unsupported', [
                'document' => null,
                'downloadUrl' => route('documents.partner-kyc.download', ['id' => $kyc->id, 'type' => $type]),
                'message' => 'Preview is not available for this file format. Please download the document to view it.'
            ]);
        }

        $mime = $this->determineMimeType($fullPath);
        $filename = "{$kyc->partner?->partner_code}_{$type}.{$ext}";

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'partner_kyc_previewed',
            'description' => "Previewed KYC document {$type} for partner {$kyc->partner?->partner_code}",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => PartnerKyc::class,
            'entity_id' => $kyc->id,
        ]);

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . addslashes($filename) . '"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
        ]);
    }

    /**
     * Get JSON metadata for Partner KYC Document.
     */
    public function infoPartnerKycDocument($id, Request $request)
    {
        $kyc = PartnerKyc::with(['partner.user', 'verifier'])->findOrFail($id);
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isSuperAdmin() && !$user->hasRole('admin') && !$user->hasRole('super-admin')) {
            if ($user->isPartner() && $kyc->partner_id !== $user->partner?->id) {
                abort(403, 'Unauthorized access to partner KYC document.');
            }
        }

        $type = $request->query('type', 'pan_file');
        $labels = [
            'pan_file' => 'PAN Card Copy',
            'aadhaar_front' => 'Aadhaar Card (Front)',
            'aadhaar_back' => 'Aadhaar Card (Back)',
            'cancelled_cheque' => 'Cancelled Bank Cheque',
            'gst_certificate' => 'GST Registration Certificate',
        ];

        $path = $kyc->$type;
        $fullPath = $path ? $this->resolveSecureFilePath($path) : null;
        $ext = $fullPath ? strtolower(pathinfo($fullPath, PATHINFO_EXTENSION)) : ($path ? strtolower(pathinfo($path, PATHINFO_EXTENSION)) : '');
        $mime = $fullPath ? $this->determineMimeType($fullPath) : 'application/octet-stream';

        $previewType = 'unsupported';
        if (in_array($ext, ['pdf'])) {
            $previewType = 'pdf';
        } elseif (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'])) {
            $previewType = 'image';
        }

        return response()->json([
            'id' => $kyc->id,
            'document_name' => $path ? basename($path) : 'No file uploaded',
            'document_type' => $labels[$type] ?? ucfirst(str_replace('_', ' ', $type)),
            'application_no' => $kyc->partner?->partner_code ?? ('#KYC-' . $kyc->id),
            'customer_name' => $kyc->partner?->user?->name ?? 'DSA Partner',
            'uploaded_by' => $kyc->partner?->company_name ?: ($kyc->partner?->user?->name ?? 'Partner'),
            'upload_date' => $kyc->created_at ? $kyc->created_at->format('d M Y, h:i A') : 'N/A',
            'verification_status' => $kyc->verification_status,
            'verifier' => $kyc->verifier?->name ?? 'Compliance Auditor',
            'file_extension' => $ext,
            'mime_type' => $mime,
            'file_exists' => (bool)$fullPath,
            'preview_type' => $previewType,
            'preview_url' => route('documents.partner-kyc.preview', ['id' => $kyc->id, 'type' => $type]),
            'download_url' => route('documents.partner-kyc.download', ['id' => $kyc->id, 'type' => $type]),
        ]);
    }

    /**
     * Download Customer Document.
     */
    public function downloadCustomerDocument($id)
    {
        $doc = CustomerDocument::with('customer.user')->findOrFail($id);
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isSuperAdmin() && !$user->hasRole('admin') && !$user->hasRole('super-admin')) {
            if ($user->isCustomer() && $user->customer?->id !== $doc->customer_id) {
                abort(403, 'Unauthorized access to customer document.');
            }
            if ($user->isPartner()) {
                $isPartnerCustomer = $doc->customer->applications()->where('partner_id', $user->partner?->id)->exists();
                if (!$isPartnerCustomer) {
                    abort(403, 'Unauthorized access to customer document.');
                }
            }
        }

        $fullPath = $this->resolveSecureFilePath($doc->file_path);
        if (!$fullPath) {
            abort(404, 'File not found on secure storage.');
        }

        ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'customer_document_downloaded',
            'description' => "Downloaded customer document #{$doc->id} ({$doc->document_type})",
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'entity_type' => CustomerDocument::class,
            'entity_id' => $doc->id,
        ]);

        return response()->download($fullPath, $doc->document_name ?: basename($doc->file_path));
    }

    /**
     * Preview Customer Document (inline).
     */
    public function previewCustomerDocument($id)
    {
        $doc = CustomerDocument::with('customer.user')->findOrFail($id);
        $user = Auth::user();

        if (!$user->isAdmin() && !$user->isSuperAdmin() && !$user->hasRole('admin') && !$user->hasRole('super-admin')) {
            if ($user->isCustomer() && $user->customer?->id !== $doc->customer_id) {
                abort(403, 'Unauthorized access to customer document.');
            }
        }

        $fullPath = $this->resolveSecureFilePath($doc->file_path);
        if (!$fullPath) {
            return response()->view('errors.document-missing', [
                'document' => $doc,
                'message' => 'The customer document file could not be located in secure storage.'
            ], 404);
        }

        $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
        if (in_array($ext, ['doc', 'docx', 'xls', 'xlsx'])) {
            return response()->view('errors.document-unsupported', [
                'document' => $doc,
                'downloadUrl' => route('documents.customer.download', $doc->id),
                'message' => 'Preview is not available for this file format. Please download the document to view it.'
            ]);
        }

        $mime = $this->determineMimeType($fullPath);
        $filename = $doc->document_name ?: basename($doc->file_path);

        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . addslashes($filename) . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
