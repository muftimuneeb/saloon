<!DOCTYPE html>
<html>
<head>
    <title>Financial Statement - Abshar Beauty Saloon</title>
    <style>
        /* ─── PDF BASE STYLING ─── */
        body { 
            font-family: 'Helvetica', 'Arial', sans-serif; 
            color: #1e293b; 
            font-size: 11px;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        
        /* ─── HEADER SECTION ─── */
        .header { 
            text-align: center; 
            border-bottom: 3px solid #0f172a; 
            padding-bottom: 15px; 
            margin-bottom: 25px; 
        }
        .header h1 { 
            margin: 0; 
            color: #0f172a; 
            text-transform: uppercase; 
            letter-spacing: 3px; 
            font-size: 24px;
            font-weight: 900;
        }
        .header p.subtitle { 
            margin: 5px 0; 
            font-size: 11px; 
            color: #64748b; 
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .header p.period {
            margin: 2px 0;
            font-size: 13px;
            color: #0f172a;
            font-weight: bold;
        }

        /* ─── SUMMARY BOXES ─── */
        .summary-container { 
            width: 100%; 
            margin-bottom: 30px;
        }
        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
        }
        .summary-box { 
            padding: 15px 10px; 
            border: 1px solid #e2e8f0; 
            text-align: center;
            background-color: #f8fafc;
            border-radius: 4px;
        }
        .label-line { 
            font-size: 9px; 
            font-weight: bold; 
            color: #64748b; 
            text-transform: uppercase; 
            margin-bottom: 5px;
            display: block;
        }
        .label-line small {
            color: #0f172a;
            font-size: 10px;
            margin-left: 3px;
        }
        .value-line { 
            font-size: 18px; 
            font-weight: 800; 
            color: #0f172a;
            display: block;
        }
        
        /* COLOR ACCENTS */
        .border-blue { border-top: 4px solid #3b82f6; }
        .border-green { border-top: 4px solid #10b981; }
        .border-red { border-top: 4px solid #ef4444; }

        /* ─── MAIN TRANSACTION TABLE ─── */
        table.main-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px;
        }
        table.main-table th { 
            background-color: #0f172a; 
            color: #ffffff; 
            padding: 12px 8px; 
            text-align: left; 
            border: 1px solid #0f172a;
            text-transform: uppercase;
            font-size: 10px;
            letter-spacing: 0.5px;
        }
        table.main-table td { 
            padding: 10px 8px; 
            border: 1px solid #e2e8f0; 
            vertical-align: middle;
        }
        .bg-stripe { background-color: #f1f5f9; }
        
        /* ─── TABLE FOOTER (TOTALS) ─── */
        table.main-table tfoot td {
            background-color: #ffffff;
            color: #0f172a;
            border-top: 2px solid #0f172a;
            border-bottom: 2px solid #0f172a;
            padding: 12px 8px;
            font-size: 11px;
        }

        /* ─── TEXT FORMATTING ─── */
        .text-end { text-align: right; }
        .text-center { text-align: center; }
        .text-success { color: #166534; font-weight: bold; }
        .text-danger { color: #991b1b; font-weight: bold; }
        .fw-bold { font-weight: bold; }
        
        /* ─── FOOTER ─── */
        .footer { 
            position: fixed; 
            bottom: 0; 
            width: 100%; 
            font-size: 9px; 
            text-align: center; 
            color: #94a3b8; 
            border-top: 1px solid #e2e8f0; 
            padding-top: 10px; 
        }
    </style>
</head>
<body>

    <!-- REPORT HEADER -->
    <div class="header">
        <h1>ABSHAR BEAUTY SALOON</h1>
        <p class="subtitle">Official Financial Statement / Cash Ledger</p>
        <p class="period">Period: {{ date('d M, Y', strtotime($start_date)) }} to {{ date('d M, Y', strtotime($end_date)) }}</p>
    </div>

    <!-- SUMMARY SECTION -->
    <div class="summary-container">
        <table class="summary-table">
            <tr>
                <td class="summary-box border-blue">
                    <span class="label-line">Opening Balance <small>Rs.</small></span>
                    <span class="value-line">{{ number_format($opening_balance, 2) }}</span>
                </td>
                <td class="summary-box border-green">
                    <span class="label-line">Total Inflow (+) <small>Rs.</small></span>
                    <span class="value-line text-success">{{ number_format($total_in, 2) }}</span>
                </td>
                <td class="summary-box border-red">
                    <span class="label-line">Total Outflow (-) <small>Rs.</small></span>
                    <span class="value-line text-danger">{{ number_format($total_out, 2) }}</span>
                </td>
                <td class="summary-box border-blue">
                    <span class="label-line">Closing Balance <small>Rs.</small></span>
                    <span class="value-line" style="color: #3b82f6;">{{ number_format($closing_balance, 2) }}</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- TRANSACTIONS LIST -->
    <h3 style="font-size: 13px; color: #0f172a; margin-bottom: 12px; border-left: 4px solid #0f172a; padding-left: 10px; text-transform: uppercase;">
        Detailed Transaction Logs
    </h3>
    
    <table class="main-table">
        <thead>
            <tr>
                <th class="text-center" width="12%">Date</th>
                <th width="15%">Category</th>
                <th width="33%">Description</th>
                <th class="text-end" width="12%">In (+)</th>
                <th class="text-end" width="12%">Out (-)</th>
                <th class="text-end" width="16%">Balance</th>
            </tr>
        </thead>
        <tbody>
            @foreach($transactions as $t)
            <tr class="{{ $loop->iteration % 2 == 0 ? 'bg-stripe' : '' }}">
                <td class="text-center">{{ date('d-M-y', strtotime($t->date)) }}</td>
                <td class="fw-bold" style="color: #334155;">{{ $t->category }}</td>
                <td style="color: #64748b; font-size: 10.5px;">{{ $t->description }}</td>
                <td class="text-end text-success">
                    {{ $t->type == 'in' ? number_format($t->amount, 2) : '-' }}
                </td>
                <td class="text-end text-danger">
                    {{ $t->type == 'out' ? number_format($t->amount, 2) : '-' }}
                </td>
                <td class="text-end fw-bold" style="background-color: #f8fafc; color: #0f172a;">
                    {{ number_format($t->running_balance, 2) }}
                </td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end fw-bold" style="letter-spacing: 1px;">PERIOD TOTALS & CLOSING (Rs.)</td>
                <td class="text-end fw-bold text-success">+ {{ number_format($total_in, 2) }}</td>
                <td class="text-end fw-bold text-danger">- {{ number_format($total_out, 2) }}</td>
                <td class="text-end fw-bold" style="font-size: 13px;">{{ number_format($closing_balance, 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <!-- PAGE FOOTER -->
    <div class="footer">
        Report Generated: {{ $generated_at }} | Management System: Abshar Beauty Saloon | Page {PAGENO} of {nbpg}
    </div>

</body>
</html>