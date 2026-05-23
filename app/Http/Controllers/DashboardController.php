<?php

namespace App\Http\Controllers;

use App\Models\{Bill, Customer, Expense, User, BillItem};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            // High-Level Summary
            'today_revenue'     => Bill::whereDate('created_at', Carbon::today())->sum('paid_amount'),
            'weekly_revenue'    => Bill::whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->sum('paid_amount'),
            'total_customers'   => Customer::count(),
            'total_dues'        => Customer::sum('total_due'),

            // Business Insights (Simplified)
            'top_staff'         => User::where('role', 'staff')->withCount('bills')->orderBy('bills_count', 'desc')->first(),
            'popular_service'   => BillItem::select('item_name', DB::raw('count(*) as total'))->groupBy('item_name')->orderBy('total', 'desc')->first(),
            
            // Operational Tables (Latest First)
            'recent_bills'      => Bill::with('customer')->latest()->take(7)->get(),
            'pending_customers' => Customer::where('total_due', '>', 0)->orderBy('total_due', 'desc')->take(7)->get(),
        ];

        return view('admin_panel.dashboard', $data);
    }
}