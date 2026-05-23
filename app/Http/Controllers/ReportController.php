<?php

namespace App\Http\Controllers;

use App\Models\CashLedger;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PDF; // Ensure you have barryvdh/laravel-dompdf installed

class ReportController extends Controller
{
    /**
     * Display the daily report view.
     */
    public function daily(Request $request)
    {
        $start_date = $request->get('start_date', Carbon::today()->format('Y-m-d'));
        $end_date = $request->get('end_date', Carbon::today()->format('Y-m-d'));

        // 1. Calculate Opening Balance
        $opening_balance = CashLedger::where('date', '<', $start_date)
            ->select(DB::raw('SUM(CASE WHEN type = "in" THEN amount ELSE -amount END) as balance'))
            ->value('balance') ?? 0;

        // 2. Fetch Transactions
        $transactions = CashLedger::whereBetween('date', [$start_date, $end_date])
                        ->orderBy('id', 'asc')
                        ->get();

        // 3. Calculate Totals
        $total_in = $transactions->where('type', 'in')->sum('amount');
        $total_out = $transactions->where('type', 'out')->sum('amount');
        $net_change = $total_in - $total_out;

        return view('admin_panel.report_daily', compact(
            'transactions', 'total_in', 'total_out', 
            'opening_balance', 'net_change', 'start_date', 'end_date'
        ));
    }

    /**
     * Generate and stream the PDF report.
     * Renamed from downloadPdf to pdf to match your route.
     */
    public function pdf(Request $request)
    {
        $start_date = $request->get('start_date', Carbon::today()->format('Y-m-d'));
        $end_date = $request->get('end_date', Carbon::today()->format('Y-m-d'));

        // 1. Calculate Opening Balance
        $opening_balance = CashLedger::where('date', '<', $start_date)
            ->select(DB::raw('SUM(CASE WHEN type = "in" THEN amount ELSE -amount END) as balance'))
            ->value('balance') ?? 0;

        // 2. Fetch Transactions
        $transactions = CashLedger::whereBetween('date', [$start_date, $end_date])
                        ->orderBy('id', 'asc')
                        ->get();

        // 3. Calculate Totals
        $total_in = $transactions->where('type', 'in')->sum('amount');
        $total_out = $transactions->where('type', 'out')->sum('amount');

        // 4. Prepare data for the view
        $data = [
            'transactions' => $transactions,
            'total_in' => $total_in,
            'total_out' => $total_out,
            'opening_balance' => $opening_balance,
            'closing_balance' => ($opening_balance + $total_in - $total_out),
            'start_date' => $start_date,
            'end_date' => $end_date,
            'generated_at' => now()->format('d-M-Y h:i A')
        ];

        // 5. Generate PDF using the view file
        $pdf = PDF::loadView('admin_panel.reports_pdf', $data);
        
        // 6. Stream the PDF to browser
        return $pdf->stream('Financial_Statement_'.$start_date.'.pdf');
    }
}