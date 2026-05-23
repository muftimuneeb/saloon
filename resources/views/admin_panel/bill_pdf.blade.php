<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Invoice #{{ $bill->invoice_no }}</title>
    <style>
        /* ═══════════════════════════════════════════
           ABSHAR BEAUTY SALOON — INVOICE PDF v2.0
           PDF-safe: table layout, no flexbox/grid
        ═══════════════════════════════════════════ */

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
            color: #2C1A32;
            font-size: 12px;
            line-height: 1.5;
            background: #ffffff;
        }

        /* ── PAGE WRAPPER ── */
        .page { padding: 0; }

        /* ══ HEADER BAND ══ */
        .header {
            background-color: #2C1A32;
            padding: 0;
        }
        .header-inner {
            padding: 28px 36px 0 36px;
        }
        .header table { width: 100%; }

        .brand-logo-circle {
            width: 64px; height: 64px;
            background-color: #8E44AD;
            border-radius: 50%;
            display: inline-block;
        }
        .brand-name {
            font-size: 22px;
            font-weight: bold;
            color: #ffffff;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .brand-sub {
            font-size: 8px;
            color: #F78FB3;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-top: 2px;
        }
        .brand-address {
            font-size: 10px;
            color: rgba(248,245,251,0.55);
            margin-top: 8px;
            line-height: 1.7;
        }

        .inv-badge-cell { text-align: right; vertical-align: top; }
        .inv-label {
            font-size: 8px;
            color: #F78FB3;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
        .inv-number {
            font-size: 28px;
            font-weight: bold;
            color: #ffffff;
            letter-spacing: 1px;
        }
        .inv-date {
            font-size: 11px;
            color: rgba(248,245,251,0.60);
            margin-top: 4px;
        }

        /* ── ACCENT STRIPE (pink + purple gradient simulation via two cells) ── */
        .stripe-table { width: 100%; border-collapse: collapse; }
        .stripe-pink   { background-color: #E84393; height: 5px; width: 35%; }
        .stripe-purple { background-color: #8E44AD; height: 5px; }

        /* ── BODY WRAPPER ── */
        .body { padding: 30px 36px; }

        /* ── BILLING INFO BAND ── */
        .info-band {
            background-color: #F8F5FB;
            border: 1px solid #D7BDE2;
            border-radius: 6px;
            padding: 18px 22px;
            margin-bottom: 24px;
        }
        .info-band table { width: 100%; }

        .micro-label {
            font-size: 8px;
            font-weight: bold;
            color: #8E44AD;
            text-transform: uppercase;
            letter-spacing: 2.5px;
            margin-bottom: 4px;
        }
        .info-name {
            font-size: 15px;
            font-weight: bold;
            color: #2C1A32;
        }
        .info-sub {
            font-size: 11px;
            color: #6c757d;
            margin-top: 2px;
        }

        .divider-v {
            border-left: 1px solid #D7BDE2;
            padding-left: 22px;
        }

        .badge-method {
            display: inline-block;
            background-color: #8E44AD;
            color: #ffffff;
            font-size: 10px;
            font-weight: bold;
            padding: 3px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ── SECTION HEADER ── */
        .section-header {
            font-size: 9px;
            font-weight: bold;
            color: #8E44AD;
            text-transform: uppercase;
            letter-spacing: 2px;
            border-bottom: 2px solid #8E44AD;
            padding-bottom: 6px;
            margin-bottom: 0;
        }

        /* ── ITEMS TABLE ── */
        .items-table { width: 100%; border-collapse: collapse; margin-top: 0; }

        .items-table thead tr {
            background-color: #2C1A32;
        }
        .items-table thead th {
            color: #ffffff;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 11px 14px;
        }

        .items-table tbody tr { border-bottom: 1px solid #EDE5F4; }
        .items-table tbody tr:nth-child(even) { background-color: #FAF7FC; }
        .items-table tbody tr:last-child { border-bottom: none; }

        .items-table td {
            padding: 12px 14px;
            font-size: 12px;
            color: #2C1A32;
            vertical-align: middle;
        }

        .item-name { font-weight: bold; color: #2C1A32; }
        .item-type-badge {
            font-size: 8px;
            color: #8E44AD;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: block;
            margin-top: 2px;
        }

        .price-cell {
            color: #6c757d;
            font-size: 11px;
        }
        .qty-bubble {
            background-color: #F2EAF4;
            color: #8E44AD;
            font-weight: bold;
            font-size: 11px;
            padding: 3px 9px;
            border-radius: 20px;
            display: inline-block;
        }
        .total-cell {
            font-weight: bold;
            color: #2C1A32;
            font-size: 13px;
        }

        .text-right  { text-align: right; }
        .text-center { text-align: center; }

        /* ── TOTALS BLOCK ── */
        .totals-outer { margin-top: 20px; }
        .totals-outer table { width: 100%; }

        /* Left: note / empty space */
        .totals-note-cell { vertical-align: top; padding-right: 20px; }
        .totals-note {
            background-color: #FAF7FC;
            border: 1px solid #D7BDE2;
            border-radius: 6px;
            padding: 14px 16px;
            font-size: 10px;
            color: #6c757d;
            line-height: 1.8;
        }
        .totals-note strong { color: #2C1A32; }

        /* Right: numbers */
        .totals-card {
            background-color: #F8F5FB;
            border: 1px solid #D7BDE2;
            border-radius: 6px;
            overflow: hidden;
            width: 280px;
        }
        .totals-row { width: 100%; border-collapse: collapse; }
        .totals-row td { padding: 9px 16px; border-bottom: 1px solid #EDE5F4; font-size: 12px; }
        .totals-row .t-label { color: #6c757d; }
        .totals-row .t-value { text-align: right; font-weight: bold; color: #2C1A32; }

        .discount-row td { color: #E84393 !important; }

        .grand-row td {
            background-color: #8E44AD !important;
            color: #ffffff !important;
            font-size: 13px;
            font-weight: bold;
            padding: 12px 16px !important;
            border-bottom: none !important;
        }

        .paid-row td { color: #2C1A32; }

        .due-row td {
            background-color: #FFF0F7 !important;
            color: #E84393 !important;
            font-weight: bold;
        }

        /* ── FOOTER ── */
        .footer-band {
            margin-top: 36px;
            border-top: 2px solid #D7BDE2;
            padding-top: 16px;
        }
        .footer-band table { width: 100%; }
        .footer-tagline {
            font-size: 13px;
            font-weight: bold;
            color: #8E44AD;
        }
        .footer-sub {
            font-size: 10px;
            color: #6c757d;
            margin-top: 3px;
        }
        .footer-right {
            text-align: right;
            font-size: 10px;
            color: #9B59B6;
        }
        .footer-right strong { color: #2C1A32; }

        /* ── BOTTOM STRIPE ── */
        .bottom-stripe { margin-top: 20px; }
        .bs-pink   { background-color: #E84393; height: 4px; width: 35%; }
        .bs-purple { background-color: #8E44AD; height: 4px; }
    </style>
</head>
<body>
<div class="page">

    {{-- ══════════ HEADER ══════════ --}}
    <div class="header">
        <div class="header-inner">
            <table>
                <tr>
                    <td style="vertical-align: middle; width: 55%;">
                        <div class="brand-name">Abshar Beauty Saloon</div>
                        <div class="brand-sub">Premium Beauty &amp; Hair Care</div>
                        <div class="brand-address">
                            House No 1117, Chandni Chowk, Haripur<br>
                            +92 320 976 3984
                        </div>
                    </td>
                    <td class="inv-badge-cell">
                        <div class="inv-label">Invoice</div>
                        <div class="inv-number">#{{ $bill->invoice_no }}</div>
                        <div class="inv-date">{{ $bill->created_at->format('d M, Y') }}</div>
                    </td>
                </tr>
            </table>
        </div>
        {{-- Bottom pink/purple stripe inside header --}}
        <table class="stripe-table" style="margin-top: 22px;">
            <tr>
                <td class="stripe-pink"></td>
                <td class="stripe-purple"></td>
            </tr>
        </table>
    </div>

    {{-- ══════════ BODY ══════════ --}}
    <div class="body">

        {{-- ── BILLING INFO ── --}}
        <div class="info-band">
            <table>
                <tr>
                    <td style="width: 48%; vertical-align: top;">
                        <div class="micro-label">Billed To</div>
                        <div class="info-name">{{ strtoupper($bill->customer->name ?? 'Walk-in Customer') }}</div>
                        @if(!empty($bill->customer->phone))
                            <div class="info-sub">{{ $bill->customer->phone }}</div>
                        @endif
                    </td>
                    <td style="width: 4%;"></td>
                    <td style="width: 48%; vertical-align: top;" class="divider-v">
                        <div class="micro-label">Payment Method</div>
                        <div style="margin-top: 4px;">
                            <span class="badge-method">{{ $bill->payment_method }}</span>
                        </div>
                        <div class="info-sub" style="margin-top: 8px;">
                            Served by: <strong>{{ $bill->staff->name ?? 'Admin' }}</strong>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        {{-- ── ITEMS TABLE ── --}}
        <div class="section-header">Services &amp; Products</div>
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 46%; text-align: left;">Description</th>
                    <th style="width: 18%; text-align: right;">Unit Price</th>
                    <th style="width: 12%; text-align: center;">Qty</th>
                    <th style="width: 24%; text-align: right;">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bill->items as $item)
                @if($item->price > 0)
                <tr>
                    <td>
                        <span class="item-name">{{ $item->item_name }}</span>
                    </td>
                    <td class="text-right price-cell">Rs. {{ number_format($item->price, 2) }}</td>
                    <td class="text-center">
                        <span class="qty-bubble">{{ $item->quantity }}</span>
                    </td>
                    <td class="text-right total-cell">Rs. {{ number_format($item->price * $item->quantity, 2) }}</td>
                </tr>
                @endif
                @endforeach
            </tbody>
        </table>

        {{-- ── TOTALS ── --}}
        <div class="totals-outer">
            <table>
                <tr>
                    <td class="totals-note-cell" style="vertical-align: bottom;">
                        <div class="totals-note">
                            <strong>Thank you for visiting Abshar!</strong><br>
                            We appreciate your trust in us.<br><br>
                            For appointments &amp; inquiries:<br>
                            <strong>+92 320 976 3984</strong>
                        </div>
                    </td>
                    <td style="vertical-align: top; text-align: right;">
                        <div class="totals-card">
                            <table class="totals-row">
                                <tr>
                                    <td class="t-label">Subtotal</td>
                                    <td class="t-value">Rs. {{ number_format($bill->subtotal, 2) }}</td>
                                </tr>
                                @if(isset($bill->discount_amount) && $bill->discount_amount > 0)
                                <tr class="discount-row">
                                    <td class="t-label" style="color: #E84393;">Discount</td>
                                    <td class="t-value" style="color: #E84393;">− Rs. {{ number_format($bill->discount_amount, 2) }}</td>
                                </tr>
                                @endif
                                <tr class="grand-row">
                                    <td>Grand Total</td>
                                    <td style="text-align: right;">Rs. {{ number_format($bill->total_amount, 2) }}</td>
                                </tr>
                                <tr class="paid-row">
                                    <td class="t-label">Paid Amount</td>
                                    <td class="t-value">Rs. {{ number_format($bill->paid_amount, 2) }}</td>
                                </tr>
                                @if($bill->due_amount > 0)
                                <tr class="due-row">
                                    <td style="color: #E84393;">Balance Due</td>
                                    <td style="text-align: right; color: #E84393;">Rs. {{ number_format($bill->due_amount, 2) }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        {{-- ── FOOTER ── --}}
        <div class="footer-band">
            <table>
                <tr>
                    <td>
                        <div class="footer-tagline">✦ Beauty is our craft, you are our priority.</div>
                        <div class="footer-sub">This is a computer-generated receipt. No signature required.</div>
                    </td>
                    <td class="footer-right">
                        <strong>Abshar Management System</strong><br>
                        &copy; {{ date('Y') }} Abshar Beauty Saloon
                    </td>
                </tr>
            </table>
        </div>

    </div>

    {{-- ══ BOTTOM ACCENT STRIPE ══ --}}
    <table class="bottom-stripe stripe-table">
        <tr>
            <td class="bs-pink"></td>
            <td class="bs-purple"></td>
        </tr>
    </table>

</div>
</body>
</html>