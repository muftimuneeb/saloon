<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Receipt — PMT-{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}</title>
    <style>
        @page {
            size: 80mm auto;
            margin: 0mm;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: #e8edf2;
            font-family: 'Courier New', Courier, monospace;
            padding: 24px 16px;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        /* ─── CONTROL BUTTONS (No-Print) ─── */
        .no-print {
            text-align: center;
            margin-bottom: 20px;
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        .ctrl-btn {
            padding: 10px 24px;
            border-radius: 6px;
            font-family: sans-serif;
            font-weight: 700;
            font-size: 13px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .btn-print { background: #0d1117; color: #fff; }
        .btn-new   { background: #1761fd; color: #fff; }
        .btn-back  { background: #64748b; color: #fff; }

        /* ─── RECEIPT WRAPPER ─── */
        .receipt-wrapper {
            width: 80mm;
            margin: 0 auto;
            background: #fff;
            padding: 14px 14px 20px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
            border-radius: 4px;
            color: #000;
        }

        /* Perforated top edge */
        .perf-top {
            height: 8px;
            background: repeating-linear-gradient(90deg, #fff 0, #fff 6px, #e8edf2 6px, #e8edf2 10px);
            margin: -14px -14px 12px;
            width: calc(100% + 28px);
        }

        /* ─── HEADER ─── */
        .receipt-header {
            text-align: center;
            padding-bottom: 10px;
            border-bottom: 2px solid #0d1117;
            margin-bottom: 10px;
        }
        .logo-wrap {
            margin-bottom: 6px;
        }
        .logo-wrap img {
            max-width: 70px;
            max-height: 70px;
            object-fit: contain;
        }
        .salon-name {
            font-size: 18px;
            font-weight: 900;
            letter-spacing: 2px;
            color: #0d1117;
            margin: 4px 0 2px;
            text-transform: uppercase;
        }
        .salon-info {
            font-size: 9.5px;
            color: #475569;
            margin: 2px 0;
            line-height: 1.4;
        }

        /* ─── BANNER ─── */
        .receipt-type-banner {
            text-align: center;
            background: #0d1117;
            color: #fff;
            font-size: 10px;
            font-weight: 900;
            letter-spacing: 1.5px;
            padding: 5px 0;
            margin-bottom: 10px;
            text-transform: uppercase;
        }

        /* ─── META ─── */
        .bill-meta {
            font-size: 10.5px;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #94a3b8;
        }
        .bill-meta table { width: 100%; }
        .bill-meta td { padding: 2px 0; }
        .bill-meta .text-right { text-align: right; }
        .payment-badge {
            display: inline-block;
            background: #0d1117;
            color: #fff;
            font-size: 8.5px;
            font-weight: 800;
            padding: 2px 7px;
            border-radius: 2px;
            margin-top: 3px;
            text-transform: uppercase;
        }

        /* ─── SUMMARY SECTION ─── */
        .summary-section {
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #94a3b8;
        }
        .summary-title {
            font-size: 9px;
            font-weight: 900;
            color: #64748b;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 10.5px;
            padding: 2px 0;
        }
        .s-value { font-weight: 700; }

        /* ─── TOTALS ─── */
        .totals-section table { width: 100%; }
        .totals-section td { font-size: 11px; padding: 3px 2px; }
        
        .paid-now-row td {
            font-size: 14px !important;
            font-weight: 900 !important;
            color: #10b981 !important;
            border-top: 1px dashed #94a3b8;
            border-bottom: 1px dashed #94a3b8;
            padding: 6px 2px !important;
        }

        .balance-row td {
            font-weight: 800;
            padding-top: 8px !important;
        }

        /* ─── FOOTER ─── */
        .receipt-footer {
            text-align: center;
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px dashed #94a3b8;
            font-size: 9.5px;
            color: #64748b;
        }
        .thank-you {
            font-size: 13px;
            font-weight: 900;
            color: #0d1117;
            letter-spacing: 2px;
            margin: 4px 0;
        }
        .badge-cleared {
            display: inline-block;
            margin-top: 8px;
            padding: 3px 10px;
            background: #dcfce7;
            color: #15803d;
            border: 1px solid #15803d;
            font-size: 9px;
            font-weight: 800;
            text-transform: uppercase;
        }

        @media print {
            .no-print { display: none !important; }
            html, body { background: #fff !important; padding: 0 !important; margin: 0 !important; width: 80mm !important; }
            .receipt-wrapper { box-shadow: none !important; border-radius: 0 !important; width: 80mm !important; margin: 0 !important; padding: 4mm 4mm 8mm !important; }
            .perf-top { display: none !important; }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button onclick="window.print()" class="ctrl-btn btn-print">🖨 PRINT NOW</button>
    <a href="{{ route('bills.create') }}" class="ctrl-btn btn-new">+ NEW BILL</a>
    <a href="{{ route('dashboard') }}" class="ctrl-btn btn-back">⬅ DASHBOARD</a>
</div>

<div class="receipt-wrapper">
    <div class="perf-top"></div>

    <!-- HEADER -->
    <div class="receipt-header">
        <div class="logo-wrap">
            <img src="{{ asset('assets/images/logo.jpeg') }}" alt="Logo">
        </div>
        <p class="salon-name">Abshar Beauty Saloon</p>
        <p class="salon-info">House No 1117, Near Dr Iftakhar</p>
        <p class="salon-info">Chandni Chowk, Sector No 1, Khalabat</p>
        <p class="salon-info">📞 03209763984</p>
    </div>

    <div class="receipt-type-banner">✓ Due Payment Receipt</div>

    <!-- META -->
    <div class="bill-meta">
        <table>
            <tr>
                <td><strong>Receipt:</strong> PMT-{{ str_pad($payment->id, 4, '0', STR_PAD_LEFT) }}</td>
                <td class="text-right"><strong>{{ $payment->created_at->format('d/m/y H:i') }}</strong></td>
            </tr>
            <tr>
                <td><strong>Invoice:</strong> #{{ $payment->bill->id }}</td>
                <td class="text-right">{{ $payment->created_at->format('d M Y') }}</td>
            </tr>
            <tr>
                <td colspan="2"><strong>Customer:</strong> {{ strtoupper($payment->bill->customer->name) }}</td>
            </tr>
            <tr>
                <td colspan="2"><span class="payment-badge">{{ $payment->payment_method }}</span></td>
            </tr>
        </table>
    </div>

    <!-- CALCULATIONS -->
    @php
        $bill = $payment->bill;
        $paidNow = $payment->amount_paid;
        $paidBeforeThis = $bill->paid_amount - $paidNow;
        $dueBeforeThis = $bill->due_amount + $paidNow;
    @endphp

    <div class="summary-section">
        <p class="summary-title">📋 Bill Summary</p>
        <div class="summary-row">
            <span>Original Bill Total</span>
            <span class="s-value">Rs. {{ number_format($bill->total_amount, 2) }}</span>
        </div>
        <div class="summary-row">
            <span>Paid Previously</span>
            <span class="s-value">Rs. {{ number_format($paidBeforeThis, 2) }}</span>
        </div>
        <div class="summary-row" style="color:#ef4444;">
            <span>Due Before This</span>
            <span class="s-value">Rs. {{ number_format($dueBeforeThis, 2) }}</span>
        </div>
    </div>

    <!-- TOTALS -->
    <div class="totals-section">
        <table>
            <tr class="paid-now-row">
                <td>PAID NOW</td>
                <td style="text-align:right;">Rs. {{ number_format($paidNow, 2) }}</td>
            </tr>
            <tr>
                <td style="color:#64748b;">Total Paid (Accumulated)</td>
                <td style="text-align:right; font-weight:700;">Rs. {{ number_format($bill->paid_amount, 2) }}</td>
            </tr>
            <tr class="balance-row">
                <td style="{{ $bill->due_amount > 0 ? 'color:#ef4444;' : 'color:#10b981;' }}">
                    {{ $bill->due_amount > 0 ? 'REMAINING DUE' : 'BALANCE' }}
                </td>
                <td style="text-align:right; {{ $bill->due_amount > 0 ? 'color:#ef4444;' : 'color:#10b981;' }}">
                    Rs. {{ number_format($bill->due_amount, 2) }}
                </td>
            </tr>
        </table>

        @if($bill->due_amount <= 0)
        <div style="text-align:center;">
            <span class="badge-cleared">✓ Account Fully Cleared</span>
        </div>
        @endif
    </div>

    <!-- FOOTER -->
    <div class="receipt-footer">
        <p class="thank-you">★ THANK YOU ★</p>
        <p>Payment received successfully!</p>
        @if($bill->due_amount <= 0)
            <p style="font-weight:900; color:#10b981; margin-top:4px;">Account is fully settled! 🎉</p>
        @endif
        <p style="font-size:7.5px; color:#94a3b8; margin-top:8px;">System Generated • Abshar Beauty Saloon • {{ date('Y') }}</p>
    </div>
</div>

<script>
    window.onload = function () { window.print(); };
</script>
</body>
</html>