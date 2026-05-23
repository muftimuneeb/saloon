<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Salary;
use App\Models\Bill;
use Illuminate\Http\Request;

class SalaryController extends Controller
{
    public function index() {
        $staff = User::where('role', 'staff')->with('salaries')->get();
        return view('salaries.index', compact('staff'));
    }

    public function store(Request $request) {
        $staff = User::findOrFail($request->user_id);
        
        // Calculate commission based on total bills handled by this staff
        $totalSales = Bill::where('user_id', $staff->id)
                          ->whereMonth('created_at', now()->month)
                          ->sum('total_amount');
        
        $commission = ($totalSales * $staff->commission_percentage) / 100;

        Salary::create([
            'user_id' => $staff->id,
            'base_salary_paid' => $staff->base_salary,
            'commission_paid' => $commission,
            'total_paid' => $staff->base_salary + $commission,
            'month_year' => now()->format('F Y'),
            'payment_date' => now(),
        ]);

        return back()->with('success', 'Salary processed for ' . $staff->name);
    }
}