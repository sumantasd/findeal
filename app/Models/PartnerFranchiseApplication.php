<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PartnerFranchiseApplication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'application_no',
        'user_id',
        'partner_id',
        'applicant_category',
        'full_name',
        'father_name',
        'dob',
        'gender',
        'phone',
        'alternate_phone',
        'email',
        'residential_address',
        'state',
        'district',
        'block',
        'gram_panchayat',
        'village_town',
        'pincode',
        'business_name',
        'business_address',
        'pan_number',
        'aadhaar_number',
        'pan_doc_path',
        'aadhaar_doc_path',
        'selfie_doc_path',
        'bank_proof_doc_path',
        'trade_license_doc_path',
        'gst_certificate_doc_path',
        'kyc_status',
        'registration_otp_verification_id',
        'registration_otp_verified_at',
        'agreement_confirmation_id',
        'agreement_status',
        'agreement_version',
        'agreement_snapshot',
        'agreement_email_status',
        'agreement_email_sent_at',
        'agreement_email_error',
        'payment_status',
        'application_status',
        'partner_code',
        'partner_code_activated_at',
        'activated_by',
        'admin_remarks',
        'reviewed_by',
        'reviewed_at',
        'submitted_at',
        'current_step',
        'session_token',
        'esign_provider',
        'esign_document_id',
        'esign_sign_url',
        'esign_status',
        'esign_signed_at',
        'esign_audit_payload',
    ];

    protected $casts = [
        'dob' => 'date',
        'partner_code_activated_at' => 'datetime',
        'registration_otp_verified_at' => 'datetime',
        'agreement_email_sent_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'submitted_at' => 'datetime',
        'esign_signed_at' => 'datetime',
        'esign_audit_payload' => 'array',
        'current_step' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class);
    }

    public function agreementConfirmation()
    {
        return $this->belongsTo(PartnerAgreementConfirmation::class, 'agreement_confirmation_id');
    }

    public function payments()
    {
        return $this->hasMany(PartnerFranchisePayment::class, 'franchise_application_id');
    }

    public function successfulPayment()
    {
        return $this->hasOne(PartnerFranchisePayment::class, 'franchise_application_id')
            ->where('status', 'successful')
            ->latest('id');
    }

    public function activator()
    {
        return $this->belongsTo(User::class, 'activated_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function hasAllMandatoryKycDocs(): bool
    {
        return !empty($this->pan_doc_path)
            && !empty($this->aadhaar_doc_path)
            && !empty($this->selfie_doc_path)
            && !empty($this->bank_proof_doc_path);
    }

    public function isAgreementSigned(): bool
    {
        return in_array($this->agreement_status, ['Signed', 'Accepted'], true);
    }

    public function getMaskedAadhaarAttribute(): string
    {
        $raw = preg_replace('/\D+/', '', (string) ($this->aadhaar_number ?? '')) ?? '';
        if ($raw === '') {
            return 'Not Provided';
        }
        if (strlen($raw) <= 4) {
            return str_repeat('X', strlen($raw));
        }
        return 'XXXX-XXXX-' . substr($raw, -4);
    }
}
