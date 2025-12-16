<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Invoice #{{ $invoice->id }}</title>
    <style>
        @page {
            margin: 0;
        }

        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            background-color: #f8f9fa;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: #fff;
            padding: 20px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            text-align: center;
            padding: 20px 0;
            background: linear-gradient(135deg, #4c6ef5, #5c7cfa);
            color: #fff;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: bold;
        }

        .header p {
            margin: 5px 0 0;
            font-size: 14px;
        }

        .invoice-info {
            margin: 20px 0;
            display: flex;
            justify-content: space-between;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 10px;
        }

        .invoice-info div {
            font-size: 14px;
        }

        .invoice-info .invoice-id {
            font-weight: bold;
            font-size: 16px;
        }

        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #4c6ef5;
            margin: 20px 0 10px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 5px;
        }

        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .details-table th, .details-table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #e9ecef;
        }

        .details-table th {
            background-color: #f1f3f5;
            font-weight: bold;
            color: #495057;
        }

        .details-table td {
            color: #495057;
        }

        .summary {
            margin-top: 20px;
            text-align: right;
        }

        .summary p {
            margin: 5px 0;
            font-size: 14px;
        }

        .summary .total {
            font-size: 18px;
            font-weight: bold;
            color: #4c6ef5;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #868e96;
        }

        .footer p {
            margin: 5px 0;
        }

        .status {
            text-align: center;
            margin-top: 20px;
        }

        .status .badge {
            display: inline-block;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .badge-paid {
            background-color: #d4edda;
            color: #155724;
        }

        .badge-pending {
            background-color: #fff3cd;
            color: #856404;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>Invoice</h1>
            <p>Dental Management System</p>
        </div>

        <!-- Invoice Info -->
        <div class="invoice-info">
            <div>
                <p class="invoice-id">Invoice #: INV-{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</p>
                <p>Date: {{ $invoice->created_at->format('F d, Y') }}</p>
                <p>Due Date: {{ $invoice->created_at->addDays(30)->format('F d, Y') }}</p>
            </div>
            <div>
                <p>Patient Name: {{ $invoice->patient->name }}</p>
                <p>Patient ID: PT-{{ str_pad($invoice->patient->id, 5, '0', STR_PAD_LEFT) }}</p>
                <p>Email: {{ $invoice->patient->email }}</p>
            </div>
        </div>

        <!-- Treatment Details -->
        <h2 class="section-title">Treatment Details</h2>
        <table class="details-table">
            <thead>
                <tr>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                @foreach($invoice->invoiceTreatment as $treatment)
                <tr>
                    <td>{{ $treatment->treatMent }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Payment Summary -->
        <h2 class="section-title">Payment Summary</h2>
        <div class="summary">
            <p>Total Amount: Rs. {{ number_format($invoice->totalAmount, 2) }}</p>
            <p>Amount Paid: Rs. {{ number_format($invoice->advanceAmount, 2) }}</p>
            <p class="total">Balance Due: Rs. {{ number_format($invoice->totalAmount - $invoice->advanceAmount, 2) }}</p>
        </div>

        <!-- Payment Status -->
        <div class="status">
            <span class="badge {{ $invoice->totalAmount <= $invoice->advanceAmount ? 'badge-paid' : 'badge-pending' }}">
                {{ $invoice->totalAmount <= $invoice->advanceAmount ? 'Paid in Full' : 'Payment Pending' }}
            </span>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for choosing our dental services!</p>
            <p>Dental Management Clinic, 123 Dental Street, Dental City, DC 12345</p>
            <p>Phone: (123) 456-7890 | Email: info@dentalmanagement.com</p>
        </div>
    </div>
</body>
</html>
