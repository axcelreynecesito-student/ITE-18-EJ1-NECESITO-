<!DOCTYPE html>
<html>
<head>
    <title>New Invoice Generated</title>
</head>
<body>
    <h1>Hello, {{ $invoice->tenant->full_name }}</h1>
    <p>A new invoice has been generated for your room.</p>
    
    <p><strong>Invoice #:</strong> {{ $invoice->id }}</p>
    <p><strong>Amount Due:</strong> ₱{{ number_format($invoice->total_amount, 2) }}</p>
    <p><strong>Due Date:</strong> {{ \Carbon\Carbon::parse($invoice->due_date)->format('F d, Y') }}</p>
    
    <p>Please make your payment before the due date to avoid penalties.</p>
    
    <p>Thank you,<br>
    Bhousekeeper Management</p>
</body>
</html>
