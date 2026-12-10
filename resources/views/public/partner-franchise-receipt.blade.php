<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Franchise Fee Receipt - {{ $payment->receipt_no }}</title>
    <style>
        body { font-family: Arial, sans-serif; color: #172B45; max-width: 720px; margin: 40px auto; padding: 0 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #CBD5E1; padding: 10px 12px; text-align: left; font-size: 14px; }
        th { background: #F4F8FC; color: #06345B; }
    </style>
</head>
<body>
    <div style="margin-bottom: 16px;">
        <img src="{{ asset('images/findeal-official-logo.jpg') }}" alt="FINDEAL Financial Services Private Limited" style="height: 48px; width: auto; object-fit: contain;">
    </div>
    <h2>FINDEAL Financial Services Private Limited — Payment Receipt</h2>
    <p>Receipt No: <strong>{{ $payment->receipt_no }}</strong> | Date: <strong>{{ $payment->paid_at?->format('d M, Y h:i A') }}</strong></p>
    <table>
        <tr><th>Application ID</th><td>{{ $application->application_no }}</td></tr>
        <tr><th>Applicant Name</th><td>{{ $application->full_name }}</td></tr>
        <tr><th>Payment Purpose</th><td><strong>Franchise Fee</strong></td></tr>
        <tr><th>Razorpay Order ID</th><td>{{ $payment->razorpay_order_id }}</td></tr>
        <tr><th>Razorpay Payment ID</th><td>{{ $payment->razorpay_payment_id }}</td></tr>
        <tr><th>Base Franchise Fee</th><td>₹{{ number_format($payment->base_amount, 2) }}</td></tr>
        <tr><th>GST ({{ number_format($payment->gst_rate, 0) }}%)</th><td>₹{{ number_format($payment->gst_amount, 2) }}</td></tr>
        <tr><th>Total Amount Paid</th><td><strong>₹{{ number_format($payment->total_amount, 2) }}</strong></td></tr>
        <tr><th>Payment Status</th><td><strong>{{ ucfirst($payment->status) }}</strong></td></tr>
    </table>
</body>
</html>
