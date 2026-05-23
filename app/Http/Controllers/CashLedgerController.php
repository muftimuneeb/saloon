<?php

namespace App\Http\Controllers;

use App\Models\CashLedger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashLedgerController extends Controller
{
    /**
     * Display the Master Cash Ledger with running balance and resolved data.
     */
    public function index(Request $request)
    {
        // 1. Fetch oldest-first so the running balance calculation starts from the beginning of time
        $ledger = CashLedger::orderBy('date', 'asc')->orderBy('id', 'asc')->get();

        // 2. Calculate running balance and resolve details (Staff & Payment Method)
        $running = 0;
        $ledger = $ledger->map(function ($entry) use (&$running) {

            // Calculate Running Balance
            $running += ($entry->type === 'in') ? $entry->amount : -$entry->amount;
            $entry->running_balance = $running;

            // Step A: Initialize default values
            $staffName = 'Admin';
            
            /** 
             * Step B: Resolve Payment Method
             * Priority 1: Check the 'payment_method' column directly in the cash_ledgers table.
             * This is the fix for your "Due Collection" entries showing as NULL in phpMyAdmin.
             */
            $paymentMethod = $entry->payment_method; 

            // Step C: Look up details from linked tables using reference_id
            if (!empty($entry->reference_id)) {
                if ($entry->type === 'in') {
                    // Look into Bills table
                    $bill = DB::table('bills')->where('id', $entry->reference_id)->first();
                    if ($bill) {
                        // Resolve Staff Name from the Bill record
                        $userId = $bill->staff_id ?? $bill->user_id ?? $bill->created_by ?? null;
                        if ($userId) {
                            $user = DB::table('users')->where('id', $userId)->value('name');
                            $staffName = $user ?? 'Admin';
                        }

                        /** 
                         * Priority 2: If the payment_method column in 'cash_ledgers' was empty,
                         * we fall back and pull it from the original 'bills' table.
                         */
                        if (empty($paymentMethod)) {
                            $paymentMethod = $bill->payment_method;
                        }
                    }
                } elseif ($entry->type === 'out') {
                    // Look into Expenses table for outflow records
                    $expense = DB::table('expenses')->where('id', $entry->reference_id)->first();
                    if ($expense) {
                        // Resolve Staff Name from the Expense record
                        $userId = $expense->staff_id ?? $expense->user_id ?? $expense->created_by ?? null;
                        if ($userId) {
                            $user = DB::table('users')->where('id', $userId)->value('name');
                            $staffName = $user ?? 'Admin';
                        }
                        
                        // Fallback for expenses payment method if needed
                        if (empty($paymentMethod)) {
                            $paymentMethod = $expense->payment_method ?? 'Cash';
                        }
                    }
                }
            }

            // Step D: Assign resolved data back to the entry object for the Blade view
            $entry->resolved_staff = $staffName;
            
            // Final fallback: If absolutely no method is found in either table, default to 'Cash'
            $entry->resolved_payment_method = $paymentMethod ?: 'Cash'; 

            return $entry;
        });

        // 3. Reverse the collection so the newest entry appears at the top for the user (DESC view)
        $ledger = $ledger->reverse()->values();

        // 4. Calculate Summary Metrics for the Top Info Cards (using raw sums for accuracy)
        $total_in        = CashLedger::where('type', 'in')->sum('amount');
        $total_out       = CashLedger::where('type', 'out')->sum('amount');
        $current_balance = $total_in - $total_out;

        // AJAX Support for dynamic page loading without refreshing
        if ($request->ajax()) {
            return view('admin_panel.ledger', compact('ledger', 'total_in', 'total_out', 'current_balance'))
                ->renderSections()['content'];
        }

        return view('admin_panel.ledger', compact('ledger', 'total_in', 'total_out', 'current_balance'));
    }
}