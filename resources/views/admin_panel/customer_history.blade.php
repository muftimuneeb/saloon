@extends('layouts.admin')
@section('title', 'Customer History')

@section('content')
<style>
    /* ─── 1. LAYOUT & HEADING (MATCHED) ─── */
    .ledger-header-area { margin-bottom: 25px; }
    .ledger-title { color: var(--ct-heading); font-weight: 800; font-size: 1.5rem; display: flex; align-items: center; }
    .ledger-title i { color: var(--cp) !important; }

    /* ─── 2. PROFILE & METRIC CARDS (MATCHED) ─── */
    .profile-card {
        background: var(--cn-card); border-radius: 12px; padding: 25px; border: 1px solid var(--cn-border);
        box-shadow: 0 4px 15px var(--cp-glow2); height: 100%; text-align: center;
    }
    .profile-avatar {
        width: 80px; height: 80px; border-radius: 20px; border: 4px solid var(--cp-xxlight);
        box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin: 0 auto 15px auto;
        background-color: var(--cd); color: white; display: flex; align-items: center; 
        justify-content: center; font-size: 30px; font-weight: 800;
    }
    
    .ledger-stat-card {
        background: var(--cn-card); border-radius: 12px; padding: 20px; border: 1px solid var(--cn-border);
        display: flex; align-items: center; justify-content: space-between;
        box-shadow: 0 4px 15px var(--cp-glow2); transition: transform 0.2s;
    }
    .ledger-stat-card:hover { transform: translateY(-3px); }
    .stat-label { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.2px; color: var(--ct-muted); }
    .stat-value { font-size: 22px; font-weight: 800; color: var(--ct-heading); margin-top: 4px; white-space: nowrap; }
    .stat-icon-bg { width: 44px; height: 44px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }

    /* ─── 3. TABLE STYLING (MATCHED) ─── */
    .table-container { background: #fff; border-radius: 12px; padding: 20px; border: 1px solid var(--cn-border); box-shadow: 0 4px 15px var(--cp-glow2); }
    #historyTable { border-collapse: collapse !important; border: 1px solid var(--cn-border) !important; width: 100% !important; }
    
    #historyTable thead th { 
        background-color: var(--cd) !important; 
        color: #ffffff !important; 
        font-weight: 700; 
        font-size: 13px; 
        padding: 12px 35px 12px 15px !important; 
        border: 1px solid var(--cd-border) !important;
        vertical-align: middle;
        position: relative;
    }

    .table tbody td { 
        padding: 12px 15px; 
        vertical-align: middle; 
        font-size: 13px; 
        border: 1px solid var(--cp-xxlight); 
        color: var(--ct-body); 
        white-space: nowrap;
    }

    /* ─── 4. DATATABLES UI & MOBILE GRID FIX ─── */
    .dataTables_wrapper .row:first-child { 
        background: var(--cp-xxlight) !important; 
        padding: 15px !important; 
        border: 1px solid var(--cn-border) !important; 
        border-radius: 8px 8px 0 0 !important;
        margin: 0 !important;
    }

    @media (max-width: 768px) {
        .ledger-header-area { flex-direction: column !important; align-items: flex-start !important; gap: 12px !important; }
        .ledger-header-area .btn-outline-brand { width: 100%; text-align: center; }

        .stat-value { font-size: 18px !important; }
        .stat-label { font-size: 9px !important; }
        .ledger-stat-card { padding: 15px 12px !important; }

        .dataTables_wrapper .row:first-child { display: flex !important; flex-direction: column !important; padding: 15px 0 !important; gap: 12px !important; }

        /* KEY ALIGNMENT FIX FROM EXPENSE PAGE */
        .dataTables_length { width: 100% !important; padding-left: 25px !important; padding-right: 15px !important; margin: 0 !important; }
        .dataTables_filter { width: 100% !important; padding-left: 12px !important; padding-right: 15px !important; margin: 0 !important; }

        .dataTables_length label, .dataTables_filter label {
            display: grid !important; grid-template-columns: 95px 1fr !important;
            align-items: center !important; width: 100% !important; margin: 0 !important;
            font-size: 13px !important; font-weight: 700 !important;
        }

        .dataTables_length select { width: 75px !important; height: 38px !important; margin: 0 !important; }
        .dataTables_filter input { width: 100% !important; height: 38px !important; margin: 0 !important; }
        
        .table-container { padding: 10px !important; }
    }

    /* ─── 5. BADGES & BUTTONS ─── */
    .status-badge { font-weight: 700; padding: 4px 10px; border-radius: 4px; font-size: 10px; text-transform: uppercase; }
    .badge-paid { background: #27ae60; color: #fff; }
    .badge-due { background: var(--c-accent); color: #fff; }

    .btn-brand { background-color: var(--cp); color: white; border: none; }
    .btn-brand:hover { background-color: var(--cd); color: white; }
    .btn-outline-brand { background-color: transparent; color: var(--cp); border: 1px solid var(--cp); }
    
    .border-left-brand  { border-left: 5px solid var(--cp) !important; }
    .border-left-accent { border-left: 5px solid var(--c-accent) !important; }

    .modal-content { border-radius: 12px !important; border: none !important; box-shadow: 0 20px 60px rgba(0,0,0,0.2) !important; }
    .modal-header { background: var(--cd) !important; color: #fff !important; }
</style>

<div class="container-fluid py-3 py-lg-4">
    
    <!-- HEADER -->
    <div class="ledger-header-area d-flex justify-content-between align-items-center">
        <div>
            <h4 class="ledger-title m-0">
                <i class="fas fa-history me-3"></i> CLIENT HISTORY
            </h4>
            <p class="text-muted mb-0 small ps-0 ps-md-5">Complete visit logs and financial records for client</p>
        </div>
        <a href="{{ route('customers.index') }}" class="btn btn-outline-brand fw-bold px-4 shadow-sm">
            <i class="fas fa-arrow-left me-1"></i> BACK TO DIRECTORY
        </a>
    </div>

    <div class="row g-3 g-lg-4">
        <!-- LEFT SIDE: PROFILE & METRICS -->
        <div class="col-lg-4">
            <div class="profile-card mb-3 mb-lg-0">
                <div class="profile-avatar">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
                <h4 class="fw-bold text-dark mb-1">{{ $customer->name }}</h4>
                <p class="text-muted mb-4 small">
                    <i class="fas fa-phone-alt me-2 text-primary"></i>{{ $customer->phone ?? 'No Phone Provided' }}
                </p>
                
                <div class="row g-3">
                    <div class="col-6 col-lg-12">
                        <div class="ledger-stat-card border-left-brand">
                            <div>
                                <div class="stat-label">TOTAL SPENT</div>
                                <div class="stat-value" style="color: var(--cp);">Rs. {{ number_format($customer->total_spent, 0) }}</div>
                            </div>
                            <div class="stat-icon-bg d-none d-sm-flex" style="background: var(--cp-xlight); color: var(--cp);">
                                <i class="fas fa-wallet"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-12">
                        <div class="ledger-stat-card border-left-accent">
                            <div>
                                <div class="stat-label">CURRENT DUES</div>
                                <div class="stat-value" style="color: var(--c-accent);">Rs. {{ number_format($customer->total_due, 0) }}</div>
                            </div>
                            <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(232, 67, 147, 0.1); color: var(--c-accent);">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE: HISTORY TABLE -->
        <div class="col-lg-8">
            <div class="table-container shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table table-hover w-100" id="historyTable">
                        <thead>
                            <tr>
                                <th width="70">Inv #</th>
                                <th>Date</th>
                                <th class="text-end">Total Bill</th>
                                <th class="text-end">Paid</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bills as $bill)
                            <tr>
                                <td class="fw-bold text-dark">{{ $bill->invoice_no }}</td>
                                {{-- data-order ensures newest entry is at top regardless of text format --}}
                                <td class="fw-bold text-muted" data-order="{{ $bill->created_at->timestamp }}">
                                    {{ $bill->created_at->format('d-M-Y') }}
                                </td>
                                <td class="text-end fw-bold text-dark">Rs. {{ number_format($bill->total_amount, 0) }}</td>
                                <td class="text-end fw-bold text-success">Rs. {{ number_format($bill->paid_amount, 0) }}</td>
                                <td class="text-center">
                                    @if($bill->due_amount > 0)
                                        <span class="status-badge badge-due">Due: {{ number_format($bill->due_amount, 0) }}</span>
                                    @else
                                        <span class="status-badge badge-paid">FULLY PAID</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        @if($bill->due_amount > 0)
                                            <button class="btn btn-sm btn-brand fw-bold px-2 px-md-3" data-bs-toggle="modal" data-bs-target="#payBillModal{{ $bill->id }}">
                                                PAY
                                            </button>
                                        @endif
                                        <a href="{{ route('bills.print', $bill->id) }}" target="_blank" class="btn btn-sm btn-outline-brand px-2">
                                            <i class="fas fa-print"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PAY MODALS -->
@foreach($bills as $bill)
    @if($bill->due_amount > 0)
    <div class="modal fade" id="payBillModal{{ $bill->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('payments.collect_due') }}" method="POST" class="modal-content">
                @csrf
                <input type="hidden" name="bill_id" value="{{ $bill->id }}">
                <div class="modal-header" style="background: var(--c-accent) !important;">
                    <h5 class="modal-title fw-bold text-white">Collect Payment: {{ $bill->invoice_no }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center p-3 rounded mb-4 border" style="background: var(--cp-xxlight); border: 1px solid var(--cn-border);">
                        <small class="text-muted text-uppercase fw-bold">Remaining Bill Balance</small>
                        <h2 class="fw-bold mb-0" style="color: var(--c-accent);">Rs. {{ number_format($bill->due_amount, 0) }}</h2>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Amount to Receive (Rs.)</label>
                        <input type="number" step="0.01" name="amount_paid" class="form-control form-control-lg text-success fw-bold" max="{{ $bill->due_amount }}" required>
                    </div>
                    <div>
                        <label class="form-label fw-bold">Payment Method</label>
                        <select name="payment_method" class="form-select form-select-lg">
                            <option value="Cash">Cash Payment</option>
                            <option value="Card">Card / Digital</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer" style="background: var(--cp-xxlight);">
                    <button type="submit" class="btn btn-lg w-100 fw-bold text-white shadow-sm" style="background: var(--c-accent);">CONFIRM RECEIPT</button>
                </div>
            </form>
        </div>
    </div>
    @endif
@endforeach

<script>
    function initializeHistoryTable() {
        if ($.fn.DataTable.isDataTable('#historyTable')) {
            $('#historyTable').DataTable().destroy();
        }

        $('#historyTable').DataTable({
            "order": [[ 1, "desc" ]], // Sort by column index 1 (Date) in descending order
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
            "dom": "<'row mb-0'<'col-sm-6'l><'col-sm-6 text-end'f>>rt<'row mt-3'<'col-sm-5'i><'col-sm-7 text-end'p>>",
            "language": {
                "search": "Filter History:", 
                "lengthMenu": "Show _MENU_",
                "searchPlaceholder": "Search invoice..."
            }
        });
    }

    $(document).ready(function() {
        initializeHistoryTable();
    });
</script>
@endsection