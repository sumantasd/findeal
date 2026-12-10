<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>FINDEAL Franchise Agreement Copy</title></head>
<body style="font-family: Arial, sans-serif; color: #172B45; line-height: 1.6; max-width: 680px; margin: 0 auto; padding: 24px;">
    <div style="margin-bottom: 16px; padding-bottom: 12px; border-bottom: 1px solid #E2E8F0;">
        <img src="{{ asset('images/findeal-official-logo.jpg') }}" alt="FINDEAL Financial Services Private Limited" style="height: 44px; width: auto; object-fit: contain;">
    </div>
    <h2 style="color: #06345B; margin-bottom: 8px;">Dear {{ $application->full_name }},</h2>
    <p>Thank you for verifying and accepting the <strong>FINDEAL Authorized Loan Service Centre (Franchise Partner) Agreement</strong> via mobile OTP.</p>
    <div style="background: #F4F7FB; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px; margin: 16px 0; font-size: 13px;">
        <div><strong>Application Reference:</strong> {{ $application->application_no }}</div>
        <div><strong>Agreement Version:</strong> {{ $application->agreement_version }}</div>
        <div><strong>Applicant Category:</strong> {{ $application->applicant_category }}</div>
        <div><strong>Accepted On:</strong> {{ now()->format('d M Y, h:i A') }}</div>
    </div>
    <p>Your accepted Agreement Copy is attached to this email and reproduced below for your records:</p>
    <pre style="white-space: pre-wrap; background: #F8FAFC; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px; font-size: 12px;">{{ $agreementContent }}</pre>
    <p style="font-size: 12px; color: #64748B; margin-top: 20px;">Findeal Financial Services Private Limited | info@findeal.in | +91 98002 10503</p>
</body>
</html>
