<?php

namespace App\Http\Controllers;

use App\Models\{Bill, BillItem, Customer, Service, Package, CashLedger, Payment, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use PDF;

class BillController extends Controller {

    // ─────────────────────────────────────────────
    //  INDEX
    // ─────────────────────────────────────────────
    public function index() {
        $query = Bill::with(['customer', 'staff']);
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }
        $bills     = $query->latest()->get();
        $packages  = Package::latest()->get();
        $customers = Customer::orderBy('name')->get();
        $services  = Service::where('status', 1)->orderBy('name')->get();
        $staff     = User::where('role', 'staff')->get();

        return view('admin_panel.bills_index', compact('bills', 'packages', 'customers', 'services', 'staff'));
    }

    // ─────────────────────────────────────────────
    //  AJAX — Check Phone Duplicate
    // ─────────────────────────────────────────────
    public function checkPhone(Request $request)
    {
        $phone = preg_replace('/[^0-9]/', '', $request->input('phone', ''));
        if (strlen($phone) < 7) {
            return response()->json(['exists' => false]);
        }
        $customer = Customer::where('phone', $phone)->first();
        if ($customer) {
            return response()->json([
                'exists'        => true,
                'customer_name' => $customer->name,
                'customer_id'   => $customer->id,
            ]);
        }
        return response()->json(['exists' => false]);
    }

    // ─────────────────────────────────────────────
    //  INVOICE LIBRARY
    // ─────────────────────────────────────────────
    public function library() {
        $query = Bill::with(['customer', 'staff']);
        if (auth()->user()->role !== 'admin') {
            $query->where('user_id', auth()->id());
        }
        $invoices = $query->latest()->get();
        return view('admin_panel.invoice_library', compact('invoices'));
    }

    // ─────────────────────────────────────────────
    //  CREATE
    // ─────────────────────────────────────────────
    public function create() {
        return redirect()->route('bills.index');
    }

    // ─────────────────────────────────────────────
    //  STORE — Save Bill
    // ─────────────────────────────────────────────
    public function store(Request $request) {

        $request->validate([
            'customer_id'    => 'nullable|exists:customers,id',
            'payment_method' => 'required|in:Cash,Online', 
            'paid_amount'    => 'required|numeric|min:0',
            'items'          => 'required|array|min:1',
            'staff_id'       => 'required|exists:users,id',
        ]);

        $cleanPhone = null;
        if ($request->customer_type === 'new') {
            $cleanPhone = preg_replace('/[^0-9]/', '', $request->new_customer_phone);
            $existing   = Customer::where('phone', $cleanPhone)->first();
            if ($existing) {
                return redirect()->back()
                    ->withInput()
                    ->with('error_msg', "The phone number $cleanPhone is already registered to customer: {$existing->name}. Please select 'Existing Client' instead.");
            }
        }

        return DB::transaction(function () use ($request, $cleanPhone) {

            // ── Customer ──
            if ($request->customer_type === 'new') {
                $customer = Customer::create([
                    'name'        => ucwords(trim($request->new_customer_name)),
                    'phone'       => $cleanPhone,
                    'total_spent' => 0,
                    'total_due'   => 0,
                ]);
                $customer_id = $customer->id;
            } else {
                $customer    = Customer::findOrFail($request->customer_id);
                $customer_id = $customer->id;
            }

            // ── Items ──
            $itemsToSave = [];
            $subtotal    = 0;

            foreach ($request->items as $item) {
                $itemName = '';
                if (isset($item['service_id']) && $item['service_id'] != '') {
                    $service  = Service::find($item['service_id']);
                    $itemName = $service ? $service->name : 'Service';
                } else {
                    $itemName = $item['name'] ?? 'Item';
                }
                $price    = floatval($item['price'] ?? 0);
                $quantity = intval($item['qty'] ?? ($item['quantity'] ?? 1));
                if ($price == 0 && $quantity == 0) continue;
                $subtotal      += $price * $quantity;
                $itemsToSave[] = ['item_name' => $itemName, 'quantity' => $quantity, 'price' => $price];
            }

            // ── Discount ──
            $raw_disc_type = strtolower(trim($request->discount_type ?? 'none'));
            if (in_array($raw_disc_type, ['percent', 'percentage', '%'])) {
                $disc_type = 'percentage';
            } elseif (in_array($raw_disc_type, ['flat', 'fixed', 'amount'])) {
                $disc_type = 'fixed';
            } else {
                $disc_type = 'none';
            }

            $disc_value  = floatval($request->discount_value ?? 0);
            $disc_amount = 0;
            if ($disc_type === 'percentage') {
                $disc_amount = ($subtotal * $disc_value) / 100;
            } elseif ($disc_type === 'fixed') {
                $disc_amount = $disc_value;
            }
            $disc_amount = max(0, min($disc_amount, $subtotal));
            $grand_total = $subtotal - $disc_amount;
            $paid_amount = floatval($request->paid_amount);
            $due_amount  = max(0, $grand_total - $paid_amount);

            // ── Invoice Number ──
            $next_id    = (Bill::max('id') ?? 0) + 1;
            $invoice_no = 'INV-' . str_pad(1000 + $next_id, 4, '0', STR_PAD_LEFT);

            // ── Bill Record ──
            $bill = Bill::create([
                'invoice_no'      => $invoice_no,
                'customer_id'     => $customer_id,
                'user_id'         => auth()->id(),
                'staff_id'        => $request->staff_id,
                'subtotal'        => $subtotal,
                'discount_type'   => $disc_type,
                'discount_value'  => $disc_value,
                'discount_amount' => $disc_amount,
                'total_amount'    => $grand_total,
                'paid_amount'     => $paid_amount,
                'due_amount'      => $due_amount,
                'payment_method'  => $request->payment_method,
            ]);

            // ── Bill Items ──
            foreach ($itemsToSave as $val) {
                BillItem::create([
                    'bill_id'   => $bill->id,
                    'item_name' => $val['item_name'],
                    'quantity'  => $val['quantity'],
                    'price'     => $val['price'],
                ]);
            }

            // ── Customer Stats ──
            $customer->increment('total_spent', $grand_total);
            if ($due_amount > 0) {
                $customer->increment('total_due', $due_amount);
            }

            // ── Cash Ledger Entry ──
            if ($paid_amount > 0) {
                $last_balance = CashLedger::orderBy('id', 'desc')->value('running_balance') ?? 0;
                $payLabel = $request->payment_method;

                CashLedger::create([
                    'date'            => now(),
                    'type'            => 'in',
                    'category'        => 'Bill Payment',
                    'payment_method'  => $payLabel, // CORRECT: Passes method
                    'amount'          => $paid_amount,
                    'running_balance' => $last_balance + $paid_amount,
                    'description'     => "Invoice {$invoice_no} — {$customer->name}",
                    'reference_id'    => $bill->id,
                ]);
            }

            // ── PDF Generation ──
            try {
                $invoiceDir = storage_path('app/public/invoices');
                if (!file_exists($invoiceDir)) {
                    mkdir($invoiceDir, 0777, true);
                }
                $pdf     = PDF::loadView('admin_panel.bill_pdf', [
                    'bill' => $bill->load(['customer', 'items', 'staff'])
                ]);
                $pdfPath = $invoiceDir . DIRECTORY_SEPARATOR . $invoice_no . '.pdf';
                file_put_contents($pdfPath, $pdf->output());
            } catch (\Exception $e) {
                \Log::error('PDF generation failed: ' . $e->getMessage());
            }

            return redirect()
                ->route('bills.print', $bill->id)
                ->with('success', "Invoice {$invoice_no} generated successfully!");
        });
    }

    // ─────────────────────────────────────────────
    //  STORE QUICK CUSTOMER (AJAX)
    // ─────────────────────────────────────────────
    public function storeQuickCustomer(Request $request) {
        $cleanPhone = preg_replace('/[^0-9]/', '', $request->phone);
        $request->merge(['phone' => $cleanPhone]);
        $request->validate([
            'name'  => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:customers,phone',
            'email' => 'nullable|email|max:100',
        ]);
        $customer = Customer::create([
            'name'        => ucwords(trim($request->name)),
            'phone'       => $cleanPhone,
            'email'       => trim($request->email ?? ''),
            'total_spent' => 0,
            'total_due'   => 0,
        ]);
        return response()->json([
            'success' => true,
            'id'      => $customer->id,
            'name'    => $customer->name,
            'phone'   => $customer->phone,
        ]);
    }

    // ─────────────────────────────────────────────
    //  COLLECT DUE (Specific Bill)
    // ─────────────────────────────────────────────
    public function collectDue(Request $request) {
        $request->validate([
            'bill_id'        => 'required|exists:bills,id',
            'amount_paid'    => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:Cash,Online',
        ]);

        return DB::transaction(function () use ($request) {
            $bill     = Bill::findOrFail($request->bill_id);
            $customer = Customer::findOrFail($bill->customer_id);
            $amount   = min(floatval($request->amount_paid), $bill->due_amount);
            $payLabel = $request->payment_method;

            $payment = Payment::create([
                'bill_id'        => $bill->id,
                'customer_id'    => $customer->id,
                'amount_paid'    => $amount,
                'payment_method' => $payLabel,
                'payment_date'   => now(),
            ]);

            $bill->increment('paid_amount', $amount);
            $bill->decrement('due_amount',  $amount);
            $customer->decrement('total_due', $amount);

            $last_balance = CashLedger::orderBy('id', 'desc')->value('running_balance') ?? 0;
            CashLedger::create([
                'date'            => now(),
                'type'            => 'in',
                'category'        => 'Due Collection',
                'payment_method'  => $payLabel, // CORRECT: Passes method
                'amount'          => $amount,
                'running_balance' => $last_balance + $amount,
                'description'     => "Due Received for #{$bill->invoice_no}",
                'reference_id'    => $bill->id,
            ]);

            return redirect()
                ->route('payments.print', $payment->id)
                ->with('success', 'Payment received successfully!');
        });
    }

    // ─────────────────────────────────────────────
    //  PAY GENERAL DUE (Used by Customer Pay Modal)
    // ─────────────────────────────────────────────
    public function payGeneralDue(Request $request) {
        $request->validate([
            'customer_id'    => 'required|exists:customers,id',
            'amount_paid'    => 'required|numeric|min:0.01',
            'payment_method' => 'required|in:Cash,Online',
        ]);

        return DB::transaction(function () use ($request) {
            $customer      = Customer::findOrFail($request->customer_id);
            $remaining_pay = floatval($request->amount_paid);
            $last_payment  = null;
            $payLabel      = $request->payment_method; // Gets "Cash" or "Online" from request

            $due_bills = Bill::where('customer_id', $customer->id)
                             ->where('due_amount', '>', 0)
                             ->orderBy('created_at', 'asc')
                             ->get();

            if ($due_bills->isEmpty()) {
                return back()->with('error', 'No pending dues found for this customer.');
            }

            foreach ($due_bills as $bill) {
                if ($remaining_pay <= 0) break;
                $apply         = min($remaining_pay, $bill->due_amount);
                $remaining_pay -= $apply;
                $last_payment = Payment::create([
                    'bill_id'        => $bill->id,
                    'customer_id'    => $customer->id,
                    'amount_paid'    => $apply,
                    'payment_method' => $payLabel,
                    'payment_date'   => now(),
                ]);
                $bill->increment('paid_amount', $apply);
                $bill->decrement('due_amount',  $apply);
            }

            $total_paid = floatval($request->amount_paid) - $remaining_pay;
            $customer->decrement('total_due', $total_paid);

            $last_balance = CashLedger::orderBy('id', 'desc')->value('running_balance') ?? 0;
            
            // SAVE TO CASH LEDGER
            CashLedger::create([
                'date'            => now(),
                'type'            => 'in',
                'category'        => 'Due Collection',
                'payment_method'  => $payLabel, // CORRECT: This will save the selected method
                'amount'          => $total_paid,
                'running_balance' => $last_balance + $total_paid,
                'description'     => "General Balance Paid: {$customer->name}",
                'reference_id'    => $last_payment ? $last_payment->bill_id : null,
            ]);

            return redirect()
                ->route('payments.print', $last_payment->id)
                ->with('success', 'Rs. ' . number_format($total_paid, 0) . ' collected successfully.');
        });
    }

    // ─────────────────────────────────────────────
    //  PRINTING
    // ─────────────────────────────────────────────
    public function print(Bill $bill) {
        $bill->load(['customer', 'items', 'staff']);
        return view('admin_panel.bill_print', compact('bill'));
    }

    public function printPayment(Payment $payment) {
        $payment->load(['bill.customer']);
        return view('admin_panel.payment_print', compact('payment'));
    }
}