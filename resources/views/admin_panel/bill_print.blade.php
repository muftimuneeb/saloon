<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt #{{ $bill->id }}</title>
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
        .salon-sub {
            font-size: 9px;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #64748b;
            margin: 0 0 6px;
            text-transform: uppercase;
        }
        .salon-info {
            font-size: 9.5px;
            color: #475569;
            margin: 2px 0;
            line-height: 1.4;
        }

        /* ─── BILL META ─── */
        .bill-meta {
            font-size: 10.5px;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 1px dashed #94a3b8;
        }
        .bill-meta table { width: 100%; }
        .bill-meta td { padding: 2px 0; vertical-align: top; }
        .bill-meta .text-right { text-align: right; white-space: nowrap; }
        .bill-meta strong { color: #0d1117; }
        .payment-badge {
            display: inline-block;
            background: #0d1117;
            color: #fff;
            font-size: 8.5px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 2px 7px;
            border-radius: 2px;
            margin-top: 3px;
        }

        /* ─── ITEMS ─── */
        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        .items-table th {
            font-size: 9.5px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 1px;
            border-bottom: 1px solid #0d1117;
            padding: 5px 3px;
            text-align: left;
        }
        .items-table td {
            font-size: 10.5px;
            padding: 5px 3px;
            vertical-align: top;
            border-bottom: 1px dashed #e2e8f0;
        }
        .col-qty   { text-align: center; width: 12%; }
        .col-total { text-align: right; width: 30%; font-weight: 700; }

        /* ─── TOTALS ─── */
        .totals-section {
            border-top: 1px solid #0d1117;
            padding-top: 6px;
        }
        .totals-section table { width: 100%; }
        .totals-section td { font-size: 11px; padding: 3px 2px; }
        .t-label { color: #475569; }
        .t-value { text-align: right; font-weight: 700; }

        .grand-total-row td {
            font-size: 14px !important;
            font-weight: 900 !important;
            color: #0d1117;
            border-top: 1px dashed #94a3b8;
            border-bottom: 1px dashed #94a3b8;
            padding: 6px 2px !important;
        }
        .paid-row td { color: #10b981 !important; font-weight: 700 !important; }
        .due-row  td { color: #ef4444 !important; font-weight: 800 !important; }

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
        .footer-sys {
            font-size: 7.5px;
            color: #94a3b8;
            margin-top: 6px;
        }

        /* ─── PRINT STYLES ─── */
        @media print {
            .no-print { display: none !important; }
            html, body {
                background: #fff !important;
                padding: 0 !important;
                margin: 0 !important;
                width: 80mm !important;
            }
            .receipt-wrapper {
                box-shadow: none !important;
                border-radius: 0 !important;
                width: 80mm !important;
                margin: 0 !important;
                padding: 4mm 4mm 8mm !important;
            }
            .perf-top { display: none !important; }
        }
    </style>
</head>
<body>

<!-- Control Buttons (hidden on print) -->
<div class="no-print">
    <button onclick="window.print()" class="ctrl-btn btn-print">🖨 PRINT NOW</button>
    <a href="{{ route('bills.create') }}" class="ctrl-btn btn-new">+ NEW BILL</a>
    <a href="{{ route('dashboard') }}" class="ctrl-btn btn-back">⬅ DASHBOARD</a>
</div>

<div class="receipt-wrapper">

    <!-- Perforated Edge -->
    <div class="perf-top"></div>

    <!-- HEADER -->
    <div class="receipt-header">
        <div class="logo-wrap">
            <img src="{{ asset('assets/images/logo.jpeg') }}" alt="Abshar Beauty Saloon Logo">
        </div>
        <p class="salon-name">Abshar Beauty Saloon</p>
        <p class="salon-sub">Premium Beauty &amp; Hair Care</p>
        <p class="salon-info">House No 1117, Near Dr Iftakhar</p>
        <p class="salon-info">Chandni Chowk, Sector No 1</p>
        <p class="salon-info">Khalabat Township, Haripur</p>
        <p class="salon-info">📞 03209763984</p>
    </div>

    <!-- BILL META -->
    <div class="bill-meta">
        <table>
            <tr>
                <td><strong>Invoice:</strong> #{{ $bill->id }}</td>
                <td class="text-right"><strong>{{ $bill->created_at->format('d/m/y H:i') }}</strong></td>
            </tr>
            <tr>
                <td colspan="2"><strong>Customer:</strong> {{ strtoupper($bill->customer->name) }}</td>
            </tr>
            <tr>
                <td colspan="2">
                    <span class="payment-badge">{{ $bill->payment_method }}</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- ITEMS — skip any row where price is 0 -->
    <table class="items-table">
        <thead>
            <tr>
                <th>Service</th>
                <th class="col-qty">Qty</th>
                <th class="col-total">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bill->items as $item)
                @if($item->price > 0)
                <tr>
                    <td>{{ $item->item_name }}</td>
                    <td class="col-qty">{{ $item->quantity }}</td>
                    <td class="col-total">Rs. {{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    <!-- TOTALS -->
    <div class="totals-section">
        <table>
            <tr>
                <td class="t-label">Subtotal</td>
                <td class="t-value">Rs. {{ number_format($bill->subtotal ?? $bill->total_amount, 2) }}</td>
            </tr>
            @if(isset($bill->discount_amount) && $bill->discount_amount > 0)
            <tr>
                <td class="t-label">Discount</td>
                <td class="t-value" style="color:#ef4444;">- Rs. {{ number_format($bill->discount_amount, 2) }}</td>
            </tr>
            @endif
            <tr class="grand-total-row">
                <td>GRAND TOTAL</td>
                <td style="text-align:right;">Rs. {{ number_format($bill->total_amount, 2) }}</td>
            </tr>
            <tr class="paid-row">
                <td class="t-label">Amount Paid</td>
                <td class="t-value">Rs. {{ number_format($bill->paid_amount, 2) }}</td>
            </tr>
            @if($bill->due_amount > 0)
            <tr class="due-row">
                <td>BALANCE DUE</td>
                <td style="text-align:right;">Rs. {{ number_format($bill->due_amount, 2) }}</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- FOOTER -->
    <div class="receipt-footer">
        <p class="thank-you">★ THANK YOU ★</p>
        <p style="margin:3px 0;">We appreciate your visit!</p>
        <p class="footer-sys">System Generated • Abshar Beauty Saloon • {{ date('Y') }}</p>
    </div>

</div>

<script>
    window.onload = function () { window.print(); };
</script>
</body>
</html>