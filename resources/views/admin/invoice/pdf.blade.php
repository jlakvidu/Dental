<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $invoice->id }}</title>
    <style>
        /* General Styles */
        body {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #334155;
            margin: 0;
            padding: 0;
        }

        .invoice-container {
            width: 100%;
            max-width: 850px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            padding: 20px;
            position: relative;
        }

        /* Patient and Payment Info */
        .info-section {
            margin-top: 20px;
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .info-box {
            flex: 1;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 15px;
        }

        .info-box h3 {
            font-size: 16px;
            font-weight: bold;
            color: #0369a1;
            margin-bottom: 10px;
            border-bottom: 2px solid #0ea5e9;
            padding-bottom: 5px;
        }

        .info-box p {
            margin: 5px 0;
            font-size: 13px;
        }

        /* Treatment Table */
        .treatment-section {
            margin-top: 20px;
        }

        .treatment-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .treatment-table th {
            background: #f1f5f9;
            color: #0369a1;
            font-size: 12px;
            font-weight: bold;
            text-align: left;
            padding: 10px;
            border-bottom: 2px solid #0ea5e9;
        }

        .treatment-table td {
            padding: 10px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 12px;
            color: #475569;
        }

        .treatment-table tr:last-child td {
            border-bottom: none;
        }

        /* Footer Section */
        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #64748b;
        }

        .footer .thank-you {
            font-size: 16px;
            font-weight: bold;
            color: #0369a1;
            margin-top: 10px;
        }

        /* Print Optimizations */
        @media print {
            body {
                background: #ffffff;
            }

            .invoice-container {
                border: none;
                box-shadow: none;
            }
        }
    </style>
</head>

<body>

    <div class="invoice-container">
        <!-- Header -->
        <div class="header-container">
            <div class="header-left">
                <h1>Dental Clinic</h1>
                <p>123 Dental Avenue, City, State</p>
                <p>Phone: (123) 456-7890 | Email: care@dentalclinic.com</p>
            </div>
            <div class="header-right">
                <h1>Invoice</h1>
                <p>#{{ str_pad($invoice->id, 5, '0', STR_PAD_LEFT) }}</p>
                <p>{{ date('F d, Y', strtotime($invoice->created_at)) }}</p>
            </div>
        </div>

        <!-- Patient and Payment Info -->
        <div class="info-section">
            <div class="info-box">
                <h3>Patient Information</h3>
                <p><strong>Name:</strong> {{ $invoice->patient->name }}</p>
                <p><strong>Age:</strong> {{ $invoice->patient->age }}</p>
                <p><strong>Gender:</strong> {{ $invoice->patient->gender }}</p>
                <p><strong>Address:</strong> {{ $invoice->patient->address }}</p>
                <p><strong>Mobile:</strong> {{ $invoice->patient->mobileNumber }}</p>
            </div>
            <div class="info-box">
                <h3>Payment Summary</h3>
                <p><strong>Total Amount:</strong> Rs {{ number_format($invoice->totalAmount, 2) }}</p>
                <p><strong>Advance Paid:</strong> Rs {{ number_format($invoice->advanceAmount, 2) }}</p>
                <p><strong>Balance Due:</strong> Rs
                    {{ number_format($invoice->totalAmount - $invoice->advanceAmount, 2) }}</p>
                <p><strong>Status:</strong>
                    @if ($invoice->totalAmount == $invoice->advanceAmount)
                        <span style="color: green;">PAID</span>
                    @elseif($invoice->advanceAmount > 0)
                        <span style="color: orange;">PARTIAL</span>
                    @else
                        <span style="color: red;">UNPAID</span>
                    @endif
                </p>
            </div>
        </div>

        <!-- Treatment Details -->
        <div class="treatment-section">
            <h3>Treatment Details</h3>
            <table class="treatment-table">
                <thead>
                    <tr>
                        <th>Treatment</th>
                        <th>Subtype</th>
                        <th>Position</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->invoiceTreatment as $treatment)
                        <tr>
                            <td>{{ $treatment->treatMent }}</td>
                            <td>{{ $treatment->subCategoryOne->name ?? '—' }}</td>
                            <td>{{ $treatment->subCategoryTwo->name ?? '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p>Thank you for choosing Dental Clinic!</p>
            <p>Please include the invoice number with your payment.</p>
            <div class="thank-you">We Appreciate Your Trust!</div>
        </div>
    </div>
</body>

</html>
