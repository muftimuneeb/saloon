<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\CashLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseController extends Controller {

    /**
     * Display a listing of expenses.
     */
    public function index() {
        $expenses = Expense::latest()->get();
        return view('admin_panel.expenses', compact('expenses'));
    }

    /**
     * Store a new expense and deduct from Cash Ledger.
     */
    public function store(Request $request) {
        $request->validate([
            'category'            => 'required|string',
            'amount'              => 'required|numeric|min:0.01',
            'expense_date'        => 'required|date',
            'payment_method'      => 'nullable|string',    // ← NEW (optional, defaults to Cash)
            'other_category_text' => 'required_if:category,Other|nullable|string|max:100',
            'note'                => 'nullable|string|max:500',
        ]);

        return DB::transaction(function () use ($request) {

            // Use "other_category_text" if category is "Other"
            $finalCategory = $request->category;
            if ($request->category === 'Other' && $request->filled('other_category_text')) {
                $finalCategory = $request->other_category_text;
            }

            $payLabel = $request->payment_method ?? 'Cash';

            // 1. Create Expense Record
            $expense = Expense::create([
                'category'       => $finalCategory,
                'amount'         => $request->amount,
                'expense_date'   => $request->expense_date,
                'payment_method' => $payLabel,             // ← store on expense too if column exists
                'note'           => $request->filled('note') ? trim($request->note) : null,
            ]);

            // 2. Build ledger description
            $description = "Expense Logged: " . $finalCategory;
            if ($expense->note) {
                $description .= " | " . $expense->note;
            }

            // 3. Auto-Update Cash Ledger (Money Out)
            $currentBalance = CashLedger::orderBy('id', 'desc')->value('running_balance') ?? 0;

            CashLedger::create([
                'date'            => $request->expense_date,
                'type'            => 'out',
                'category'        => 'Expense',
                'payment_method'  => $payLabel,            // ← NEW
                'amount'          => $request->amount,
                'running_balance' => $currentBalance - $request->amount,
                'description'     => $description,
                'reference_id'    => $expense->id,
            ]);

            return back()->with('success', 'Expense recorded & cash deducted from ledger!');
        });
    }

    /**
     * Delete an expense record.
     */
    public function destroy(Expense $expense) {
        $expense->delete();
        return back()->with('success', 'Expense record deleted successfully.');
    }
}