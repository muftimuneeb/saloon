<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Bill;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->get();
        return view('admin_panel.customers', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Clean phone number: Keep only digits
        $cleanPhone = preg_replace('/[^0-9]/', '', $request->phone);

        if (!empty($cleanPhone)) {
            // Check if this phone number already exists
            $existing = Customer::where('phone', $cleanPhone)->first();

            if ($existing) {
                return back()
                    ->withInput()
                    ->with('error_msg', "The phone number $cleanPhone is already registered to: {$existing->name}. Please search for the existing profile.");
            }
        }

        Customer::create([
            'name'  => ucwords(trim($request->name)),
            'phone' => $cleanPhone,
            'total_spent' => 0,
            'total_due'   => 0
        ]);

        return back()->with('success', 'Customer Registered Successfully!');
    }

    public function show(Customer $customer)
    {
        $bills = Bill::where('customer_id', $customer->id)->latest()->get();
        return view('admin_panel.customer_history', compact('customer', 'bills'));
    }
}