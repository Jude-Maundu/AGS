<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Reminder - {{ $business_name }}</title>
    <style>
        /* Reset styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, #667eea20 0%, #764ba220 100%);
            color: #1a1f36;
            line-height: 1.6;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        /* Header with geometric pattern */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .header::after {
            content: '';
            position: absolute;
            bottom: -50%;
            left: -20%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .header-content {
            position: relative;
            z-index: 1;
        }
        
        .header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -0.5px;
            color: white;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 16px;
            margin-top: 10px;
        }
        
        .business-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            padding: 8px 20px;
            border-radius: 50px;
            color: white;
            font-weight: 600;
            font-size: 14px;
            margin-top: 15px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        /* Content area */
        .content {
            padding: 40px 30px;
        }
        
        .greeting {
            font-size: 18px;
            margin-bottom: 20px;
        }
        
        .greeting strong {
            color: #667eea;
        }
        
        /* Status Banner */
        .status-banner {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-radius: 16px;
            padding: 20px;
            margin: 25px 0;
            border: 1px solid #fbbf24;
            position: relative;
            overflow: hidden;
        }
        
        .status-banner.overdue {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-color: #ef4444;
        }
        
        .status-banner.upcoming {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            border-color: #10b981;
        }
        
        .status-icon {
            font-size: 24px;
            margin-bottom: 10px;
        }
        
        .status-title {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .status-text {
            font-size: 14px;
            opacity: 0.8;
        }
        
        /* Invoice Card */
        .invoice-card {
            background: #f8fafc;
            border-radius: 20px;
            padding: 25px;
            margin: 25px 0;
            border: 1px solid #e2e8f0;
        }
        
        .invoice-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px dashed #cbd5e1;
        }
        
        .invoice-number {
            font-size: 20px;
            font-weight: 700;
            color: #1e293b;
        }
        
        .invoice-badge {
            background: #667eea;
            color: white;
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }
        
        .invoice-details-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        
        .detail-item {
            display: flex;
            flex-direction: column;
        }
        
        .detail-label {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            margin-bottom: 5px;
        }
        
        .detail-value {
            font-size: 18px;
            font-weight: 600;
            color: #1e293b;
        }
        
        .detail-value.highlight {
            color: #ef4444;
            font-size: 24px;
        }
        
        .detail-value.success {
            color: #10b981;
        }
        
        /* Amount Display */
        .amount-box {
            background: white;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            margin: 25px 0;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
        
        .amount-label {
            font-size: 14px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        
        .amount-value {
            font-size: 48px;
            font-weight: 700;
            color: #ef4444;
            line-height: 1.2;
            margin-bottom: 5px;
        }
        
        .amount-currency {
            font-size: 24px;
            color: #94a3b8;
        }
        
        /* Custom Message */
        .custom-message {
            background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
            border-radius: 16px;
            padding: 20px;
            margin: 25px 0;
            border-left: 4px solid #3b82f6;
        }
        
        .custom-message p {
            color: #1e40af;
        }
        
        .message-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #1e40af;
            margin-bottom: 10px;
        }
        
        /* CTA Button */
        .cta-container {
            text-align: center;
            margin: 30px 0;
        }
        
        .cta-button {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 16px 40px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 18px;
            letter-spacing: 0.5px;
            box-shadow: 0 10px 20px -5px rgba(102, 126, 234, 0.4);
            transition: all 0.3s ease;
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -5px rgba(102, 126, 234, 0.5);
        }
        
        .cta-button i {
            margin-left: 8px;
        }
        
        /* Payment Methods */
        .payment-methods {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 25px;
            margin: 30px 0;
        }
        
        .payment-methods h3 {
            color: #1e293b;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .payment-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .payment-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: #f8fafc;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
        }
        
        .payment-icon {
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        
        .payment-info {
            flex: 1;
        }
        
        .payment-name {
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 2px;
        }
        
        .payment-desc {
            font-size: 11px;
            color: #64748b;
        }
        
        /* Contact Card */
        .contact-card {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border-radius: 20px;
            padding: 25px;
            margin: 30px 0;
            border: 1px solid #e2e8f0;
        }
        
        .contact-row {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 10px 0;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .contact-row:last-child {
            border-bottom: none;
        }
        
        .contact-icon {
            width: 40px;
            height: 40px;
            background: #667eea20;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #667eea;
        }
        
        .contact-content {
            flex: 1;
        }
        
        .contact-label {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 2px;
        }
        
        .contact-value {
            font-weight: 600;
            color: #1e293b;
        }
        
        .contact-value a {
            color: #667eea;
            text-decoration: none;
        }
        
        .contact-value a:hover {
            text-decoration: underline;
        }
        
        /* Disclaimer */
        .disclaimer {
            background: #f1f5f9;
            border-radius: 12px;
            padding: 20px;
            margin: 25px 0;
            font-size: 13px;
            color: #475569;
        }
        
        /* Footer */
        .footer {
            background: #1e293b;
            padding: 30px;
            color: #94a3b8;
            text-align: center;
        }
        
        .footer p {
            margin: 5px 0;
        }
        
        .footer a {
            color: #cbd5e1;
            text-decoration: none;
        }
        
        .footer a:hover {
            color: white;
        }
        
        .social-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin: 20px 0;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: #334155;
            border-radius: 50%;
            color: white;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: #475569;
            transform: translateY(-2px);
        }
        
        .copyright {
            font-size: 12px;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid #334155;
        }
        
        /* Divider */
        .divider {
            height: 2px;
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
            margin: 30px 0;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .invoice-details-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .payment-grid {
                grid-template-columns: 1fr;
            }
            
            .amount-value {
                font-size: 36px;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .content {
                padding: 25px 20px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header with Branding -->
        <div class="header">
            <div class="header-content">
                <h1>💳 Payment Reminder</h1>
                <div class="business-badge">
                    {{ $business_name }}
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Greeting -->
            <div class="greeting">
                Hello <strong>{{ $customer_name }}</strong>,
            </div>

            <p style="margin-bottom: 20px;">We hope this message finds you well. This is a friendly reminder regarding an outstanding payment on your account.</p>

            <!-- Status Banner based on due date -->
            @php
                $isOverdue = $due_date->isPast();
                $isDueSoon = !$isOverdue && now()->diffInDays($due_date) <= 3;
            @endphp

            <div class="status-banner {{ $isOverdue ? 'overdue' : ($isDueSoon ? 'upcoming' : '') }}">
                <div class="status-icon">
                    @if($isOverdue)
                        ⚠️
                    @elseif($isDueSoon)
                        🔔
                    @else
                        📅
                    @endif
                </div>
                <div class="status-title">
                    @if($isOverdue)
                        Payment Overdue
                    @elseif($isDueSoon)
                        Payment Due Soon
                    @else
                        Upcoming Payment
                    @endif
                </div>
                <div class="status-text">
                    @if($isOverdue)
                        This invoice was due {{ $due_date->diffForHumans() }}. Please arrange payment immediately.
                    @elseif($isDueSoon)
                        Your payment is due in {{ now()->diffInDays($due_date) }} days.
                    @else
                        Your payment is due on {{ $due_date->format('F d, Y') }}.
                    @endif
                </div>
            </div>

            <!-- Invoice Card -->
            <div class="invoice-card">
                <div class="invoice-header">
                    <span class="invoice-number">#{{ $invoice_number }}</span>
                    <span class="invoice-badge">INVOICE</span>
                </div>
                
                <div class="invoice-details-grid">
                    <div class="detail-item">
                        <span class="detail-label">Issue Date</span>
                        <span class="detail-value">{{ $due_date->format('F d, Y') }}</span>
                    </div>
                    <div class="detail-item">
                        <span class="detail-label">Due Date</span>
                        <span class="detail-value {{ $isOverdue ? 'highlight' : 'success' }}">
                            {{ $due_date->format('F d, Y') }}
                            @if($isOverdue)
                                ({{ $due_date->diffInDays(now()) }} days overdue)
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <!-- Amount Due -->
            <div class="amount-box">
                <div class="amount-label">Total Amount Due</div>
                <div class="amount-value">
                    <span class="amount-currency">KSh</span> {{ number_format($balance_due, 2) }}
                </div>
                <div style="color: #64748b; font-size: 14px;">
                    Outstanding balance on invoice #{{ $invoice_number }}
                </div>
            </div>

            <!-- Custom Message -->
            @if($message)
            <div class="custom-message">
                <div class="message-label">
                    <span>📝</span> Message from {{ $business_name }}
                </div>
                <p>{{ $message }}</p>
            </div>
            @endif

            <!-- Call to Action -->
            <div class="cta-container">
                <a href="{{ $payment_url }}" class="cta-button">
                    Pay Now Online
                    <span style="font-size: 20px;">→</span>
                </a>
                <p style="margin-top: 12px; font-size: 13px; color: #64748b;">
                    Secure payment powered by our payment gateway
                </p>
            </div>

            <div class="divider"></div>

            <!-- Payment Methods -->
            <div class="payment-methods">
                <h3>
                    <span>💳</span> Payment Methods
                </h3>
                
                <div class="payment-grid">
                    <div class="payment-item">
                        <div class="payment-icon">📱</div>
                        <div class="payment-info">
                            <div class="payment-name">M-Pesa</div>
                            <div class="payment-desc">Instant mobile payment</div>
                        </div>
                    </div>
                    
                    <div class="payment-item">
                        <div class="payment-icon">🏦</div>
                        <div class="payment-info">
                            <div class="payment-name">Bank Transfer</div>
                            <div class="payment-desc">Contact for bank details</div>
                        </div>
                    </div>
                    
                    <div class="payment-item">
                        <div class="payment-icon">💵</div>
                        <div class="payment-info">
                            <div class="payment-name">Cash</div>
                            <div class="payment-desc">Visit our office</div>
                        </div>
                    </div>
                    
                    <div class="payment-item">
                        <div class="payment-icon">📄</div>
                        <div class="payment-info">
                            <div class="payment-name">Cheque</div>
                            <div class="payment-desc">Payable to {{ $business_name }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="contact-card">
                <h3 style="color: #1e293b; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                    <span>📞</span> Need Help?
                </h3>
                
                <div class="contact-row">
                    <div class="contact-icon">📱</div>
                    <div class="contact-content">
                        <div class="contact-label">Phone</div>
                        <div class="contact-value">
                            <a href="tel:{{ $business_phone }}">{{ $business_phone }}</a>
                        </div>
                    </div>
                </div>
                
                <div class="contact-row">
                    <div class="contact-icon">✉️</div>
                    <div class="contact-content">
                        <div class="contact-label">Email</div>
                        <div class="contact-value">
                            <a href="mailto:{{ $business_email }}">{{ $business_email }}</a>
                        </div>
                    </div>
                </div>
                
                <div class="contact-row">
                    <div class="contact-icon">⏰</div>
                    <div class="contact-content">
                        <div class="contact-label">Business Hours</div>
                        <div class="contact-value">Mon - Fri, 8:00 AM - 5:00 PM</div>
                    </div>
                </div>
            </div>

            <!-- Important Note -->
            <div class="disclaimer">
                <strong>📌 Note:</strong> If you have already made this payment, please disregard this reminder. 
                If you made a payment within the last 24 hours, it may not be reflected in our system yet.
                For any questions or concerns, please contact our support team.
            </div>

            <p style="color: #1e293b; font-style: italic; text-align: center;">
                Thank you for choosing {{ $business_name }}. We appreciate your business and prompt attention to this matter.
            </p>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p style="font-weight: 600; color: white;">{{ $business_name }}</p>
            <p style="margin-top: 10px;">Providing quality service since 2010</p>
            
            <div class="social-links">
                <a href="#" aria-label="Facebook">f</a>
                <a href="#" aria-label="Twitter">t</a>
                <a href="#" aria-label="Instagram">ig</a>
                <a href="#" aria-label="LinkedIn">in</a>
            </div>
            
            <div class="copyright">
                <p>This is an automated payment reminder. Please do not reply to this email.</p>
                <p style="margin-top: 10px;">&copy; {{ now()->year }} {{ $business_name }}. All rights reserved.</p>
                <p style="margin-top: 5px;">
                    <a href="#">Privacy Policy</a> | <a href="#">Terms of Service</a> | <a href="#">Unsubscribe</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>