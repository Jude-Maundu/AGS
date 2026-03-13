<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt #{{ $payment->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f3f4f6;
            padding: 20px;
            color: #1f2937;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            page-break-after: always;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
            border-bottom: 2px solid #059669;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 32px;
            color: #1f2937;
            margin-bottom: 5px;
        }

        .header p {
            color: #6b7280;
            font-size: 14px;
        }

        .receipt-info {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .receipt-info-item {
            background: #f9fafb;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #059669;
        }

        .receipt-info-item label {
            display: block;
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .receipt-info-item value {
            display: block;
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
        }

        .divider {
            border: none;
            border-top: 1px solid #e5e7eb;
            margin: 30px 0;
        }

        .section-title {
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            color: #1f2937;
            margin-bottom: 15px;
            margin-top: 30px;
            border-bottom: 2px solid #f3f4f6;
            padding-bottom: 10px;
        }

        .details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        .detail {
            margin-bottom: 15px;
        }

        .detail label {
            display: block;
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .detail value {
            display: block;
            font-size: 16px;
            color: #1f2937;
            font-weight: 500;
        }

        .payment-summary {
            background: #f0fdf4;
            padding: 25px;
            border-radius: 8px;
            border: 2px solid #059669;
            margin-bottom: 30px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .summary-row.total {
            border-top: 2px solid #059669;
            padding-top: 12px;
            font-size: 20px;
            font-weight: bold;
            color: #059669;
        }

        .status-badge {
            display: inline-block;
            background: #10b981;
            color: white;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
            color: #6b7280;
            font-size: 12px;
            line-height: 1.6;
        }

        .actions {
            text-align: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        button {
            background: #059669;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            margin: 5px;
            transition: background 0.3s;
        }

        button:hover {
            background: #047857;
        }

        @media print {
            body {
                background: white;
                padding: 0;
            }

            .container {
                box-shadow: none;
                padding: 0;
            }

            .actions {
                display: none;
            }

            button {
                display: none;
            }
        }

        @media (max-width: 600px) {
            .receipt-info {
                grid-template-columns: 1fr;
            }

            .details-grid {
                grid-template-columns: 1fr;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container" id="receipt">
        <div class="actions">
            <button onclick="window.print()">🖨️ Print Receipt</button>
            <button onclick="downloadPDF()">📥 Download PDF</button>
        </div>

        <!-- Header -->
        <div class="header">
            <h1>PAYMENT RECEIPT</h1>
            <p>Official Payment Confirmation Document</p>
        </div>

        <!-- Receipt Info -->
        <div class="receipt-info">
            <div class="receipt-info-item">
                <label>Receipt Number</label>
                <value>#{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</value>
            </div>
            <div class="receipt-info-item">
                <label>Receipt Date</label>
                <value>{{ $payment->created_at->format('M d, Y') }}</value>
            </div>
            <div class="receipt-info-item">
                <label>Status</label>
                <value><span class="status-badge">{{ ucfirst($payment->status) }}</span></value>
            </div>
        </div>

        <hr class="divider">

        <!-- Details Section -->
        <h3 class="section-title">Payment Details</h3>
        <div class="details-grid">
            <!-- Left Column -->
            <div>
                <div class="detail">
                    <label>Invoice Number</label>
                    <value>#{{ $payment->invoice->invoice_number }}</value>
                </div>
                <div class="detail">
                    <label>Customer Name</label>
                    <value>{{ $payment->customer->first_name }} {{ $payment->customer->last_name }}</value>
                </div>
                <div class="detail">
                    <label>Customer Phone</label>
                    <value>{{ $payment->customer->phone ?? 'N/A' }}</value>
                </div>
                <div class="detail">
                    <label>Payment Method</label>
                    <value>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</value>
                </div>
            </div>

            <!-- Right Column -->
            <div>
                <div class="detail">
                    <label>Payment Date</label>
                    <value>{{ $payment->payment_date->format('M d, Y h:i A') }}</value>
                </div>
                <div class="detail">
                    <label>Transaction ID</label>
                    <value>{{ $payment->transaction_id ?? 'N/A' }}</value>
                </div>
                @if($payment->reference)
                <div class="detail">
                    <label>Reference Code (M-Pesa)</label>
                    <value>{{ $payment->reference }}</value>
                </div>
                @endif
                @if($payment->reference_number)
                <div class="detail">
                    <label>Reference Number</label>
                    <value>{{ $payment->reference_number }}</value>
                </div>
                @endif
            </div>
        </div>

        <hr class="divider">

        <!-- Payment Summary -->
        <h3 class="section-title">Payment Summary</h3>
        <div class="payment-summary">
            <div class="summary-row">
                <span>Invoice Amount:</span>
                <strong>Ksh {{ number_format($payment->invoice->total, 2) }}</strong>
            </div>
            <div class="summary-row">
                <span>Previous Payments:</span>
                <strong>Ksh {{ number_format($payment->invoice->payments()->where('id', '!=', $payment->id)->sum('amount'), 2) }}</strong>
            </div>
            <div class="summary-row">
                <span>This Payment:</span>
                <strong>Ksh {{ number_format($payment->amount, 2) }}</strong>
            </div>
            <div class="summary-row total">
                <span>Total Paid:</span>
                <strong>Ksh {{ number_format($payment->invoice->payments()->sum('amount'), 2) }}</strong>
            </div>
            <div class="summary-row" style="margin-top: 12px; border-top: 2px solid #059669; padding-top: 12px;">
                <span>Outstanding Balance:</span>
                <strong>Ksh {{ number_format(max(0, $payment->invoice->total - $payment->invoice->payments()->sum('amount')), 2) }}</strong>
            </div>
        </div>

        <!-- Additional Notes -->
        @if($payment->notes)
        <hr class="divider">
        <h3 class="section-title">Notes</h3>
        <p style="color: #4b5563; line-height: 1.6;">{{ $payment->notes }}</p>
        @endif

        <!-- Footer -->
        <div class="footer">
            <p>This is an official payment receipt generated automatically on {{ now()->format('F d, Y \a\t h:i A') }}</p>
            <p style="margin-top: 10px;">Please retain this receipt for your financial records</p>
            <p style="margin-top: 10px; font-weight: 600;">AGS Garage - Professional Auto Service Management</p>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
    <script>
        function downloadPDF() {
            const element = document.getElementById('receipt');
            const opt = {
                margin: 10,
                filename: 'receipt-{{ $payment->id }}.pdf',
                image: { type: 'jpeg', quality: 0.98 },
                html2canvas: { scale: 2 },
                jsPDF: { orientation: 'portrait', unit: 'mm', format: 'a4' }
            };
            html2pdf().set(opt).from(element).save();
        }
    </script>
</body>
</html>
