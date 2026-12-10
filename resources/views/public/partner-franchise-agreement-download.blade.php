<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FINDEAL Franchise Agreement - {{ $application->application_no }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #172B45; max-width: 800px; margin: 40px auto; padding: 0 20px; line-height: 1.6; }
        .header { border-bottom: 3px solid #06345B; padding-bottom: 12px; margin-bottom: 24px; }
        .badge { display: inline-block; background: #06345B; color: #fff; padding: 4px 10px; font-size: 12px; border-radius: 4px; }
        pre { white-space: pre-wrap; font-family: inherit; background: #F8FAFC; padding: 20px; border: 1px solid #CBD5E1; border-radius: 8px; }
    </style>
</head>
<body>
    <div class="header">
        <div style="margin-bottom: 10px;">
            <img src="{{ asset('images/findeal-official-logo.jpg') }}" alt="FINDEAL Financial Services Private Limited" style="height: 48px; width: auto; object-fit: contain;">
        </div>
        <span class="badge">FINDEAL FINANCIAL SERVICES PRIVATE LIMITED</span>
        <h2>Authorized Franchise Partner Agreement ({{ $application->agreement_version ?? 'v1.0' }})</h2>
        <p>Application Reference: <strong>{{ $application->application_no }}</strong> | Status: <strong>{{ $application->agreement_status }}</strong></p>
    </div>
    <pre>{{ $content }}</pre>
</body>
</html>
