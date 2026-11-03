<?php

namespace App\Http\Controllers;

use App\Models\CustomerDocument;
use App\Models\ApplicationDocument;
use App\Models\PartnerKyc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentAccessController extends Controller
{
    public function downloadCustomerDocument($id)
    {
        $doc = CustomerDocument::findOrFail($id);
        $user = Auth::user();

        // Security check
        if ($user->isCustomer() && $user->customer?->id !== $doc->customer_id) {
            abort(403, 'Unauthorized access to customer document.');
        }

        if ($user->isPartner()) {
            $isPartnerCustomer = $doc->customer->applications()->where('partner_id', $user->partner?->id)->exists();
            if (!$isPartnerCustomer) {
                abort(403, 'Unauthorized access to customer document.');
            }
        }

        if (!Storage::disk('local')->exists($doc->file_path)) {
            abort(404, 'File not found on secure storage.');
        }

        return Storage::disk('local')->download($doc->file_path, $doc->document_name);
    }

    public function downloadApplicationDocument($id)
    {
        $doc = ApplicationDocument::findOrFail($id);
        $user = Auth::user();

        if ($user->isCustomer() && $user->customer?->id !== $doc->customer_id) {
            abort(403, 'Unauthorized access to application document.');
        }

        if ($user->isPartner() && $doc->application->partner_id !== $user->partner?->id) {
            abort(403, 'Unauthorized access to partner customer document.');
        }

        if ($user->isEmployee() && $doc->application->employee_id !== $user->employee?->id) {
            // allow employee if in same team or admin
            if (!$user->isAdmin()) {
                abort(403, 'Unauthorized access to assigned document.');
            }
        }

        if (!Storage::disk('local')->exists($doc->file_path)) {
            abort(404, 'File not found on secure storage.');
        }

        return Storage::disk('local')->download($doc->file_path, $doc->document_name);
    }

    public function downloadPartnerKycDocument($id, Request $request)
    {
        $kyc = PartnerKyc::findOrFail($id);
        $user = Auth::user();

        if ($user->isPartner() && $kyc->partner_id !== $user->partner?->id) {
            abort(403, 'Unauthorized access to partner KYC document.');
        }

        $type = $request->query('type', 'pan_file');
        $path = $kyc->$type;

        if (!$path || !Storage::disk('local')->exists($path)) {
            abort(404, 'File not found on secure storage.');
        }

        return Storage::disk('local')->download($path);
    }
}
