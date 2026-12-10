<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>FINDEAL Franchise Application Submitted</title></head>
<body style="font-family: Arial, sans-serif; color: #172B45; line-height: 1.6; max-width: 680px; margin: 0 auto; padding: 24px;">
    <div style="margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #E2E8F0;">
        <img src="{{ asset('images/findeal-official-logo.jpg') }}" alt="FINDEAL Financial Services Private Limited" style="height: 44px; width: auto; object-fit: contain;">
    </div>
    <h2 style="color: #06345B;">Application Submitted Successfully</h2>
    <p>Dear {{ $application->full_name }},</p>
    <p>Your application to become an Authorized FINDEAL Franchise Partner has been submitted and is currently <strong>Pending Verification</strong>.</p>
    <div style="background: #F4F7FB; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px; margin: 16px 0; font-size: 13px;">
        <div><strong>Application ID:</strong> {{ $application->application_no }}</div>
        <div><strong>Applicant Category:</strong> {{ $application->applicant_category }}</div>
        <div><strong>Franchise Fee Status:</strong> {{ $application->payment_status }}</div>
        <div><strong>Submitted At:</strong> {{ $application->submitted_at?->format('d M Y, h:i A') }}</div>
    </div>
    <p>You can log in to your FINDEAL account anytime to track your KYC verification, download your receipt &amp; agreement copy, and check your Partner Code activation status.</p>
    <p style="font-size: 12px; color: #64748B; margin-top: 20px;">Findeal Financial Services Private Limited | info@findeal.in | +91 98002 10503</p>
</body>
</html>
