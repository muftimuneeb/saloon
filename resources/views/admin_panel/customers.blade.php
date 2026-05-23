@extends('layouts.admin')
@section('title', 'Client Directory')

@section('content')
<style>
    /* ─── 1. LAYOUT & HEADING (MATCHED TO EXPENSE) ─── */
    .ledger-header-area { margin-bottom: 25px; }
    .ledger-title { color: var(--ct-heading); font-weight: 800; font-size: 1.5rem; display: flex; align-items: center; }
    .ledger-title i { color: var(--cp) !important; }

    /* ─── 2. PREMIUM METRIC CARDS (MATCHED TO EXPENSE) ─── */
    .ledger-stat-card {
        background: var(--cn-card); border-radius: 12px; padding: 22px; border: 1px solid var(--cn-border);
        display: flex; align-items: center; justify-content: space-between;
        box-shadow: 0 4px 15px var(--cp-glow2); height: 100%;
        transition: transform 0.2s;
    }
    .ledger-stat-card:hover { transform: translateY(-3px); }
    .stat-label { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.2px; color: var(--ct-muted); }
    .stat-value { font-size: 24px; font-weight: 800; color: var(--ct-heading); margin-top: 5px; white-space: nowrap; }
    .stat-icon-bg { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }

    /* ─── 3. TABLE STYLING (MATCHED TO EXPENSE) ─── */
    .table-container { background: #fff; border-radius: 12px; padding: 20px; border: 1px solid var(--cn-border); box-shadow: 0 4px 15px var(--cp-glow2); }
    #customerTable { border-collapse: collapse !important; border: 1px solid var(--cn-border) !important; width: 100% !important; }

    #customerTable thead th {
        background-color: var(--cd) !important;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 13px;
        padding: 12px 35px 12px 15px !important;
        border: 1px solid var(--cd-border) !important;
        vertical-align: middle;
        position: relative;
    }

    .table tbody td { padding: 12px 15px; vertical-align: middle; font-size: 13px; border: 1px solid var(--cp-xxlight); color: var(--ct-body); white-space: nowrap; }

    /* ─── 4. DATATABLES UI (MATCHED TO EXPENSE) ─── */
    .dataTables_wrapper .row:first-child {
        background: var(--cp-xxlight) !important;
        padding: 15px !important;
        border: 1px solid var(--cn-border) !important;
        border-radius: 8px 8px 0 0 !important;
        margin: 0 !important;
    }
    .dataTables_length select {
        appearance: none !important;
        border: 1px solid var(--cn-border) !important;
        border-radius: 6px !important;
        padding: 4px 28px 4px 10px !important;
        margin: 0 8px !important;
        background-color: #fff !important;
        cursor: pointer;
    }
    .dataTables_filter input {
        border: 1px solid var(--cn-border) !important;
        border-radius: 6px; padding: 6px 12px; margin-left: 10px;
        outline: none; background: #fff;
    }
    .pagination .page-link { color: var(--cd); font-size: 13px; }
    .page-item.active .page-link { background-color: var(--cp) !important; border-color: var(--cp) !important; color: #fff !important; }

    /* ─── 5. STATUS BADGES ─── */
    .status-badge { font-weight: 700; padding: 4px 10px; border-radius: 4px; font-size: 10px; text-transform: uppercase; }
    .badge-due { background: var(--c-accent); color: #fff; }
    .badge-clear { background: #27ae60; color: #fff; }

    .border-left-brand  { border-left: 5px solid var(--cp) !important; }
    .border-left-green  { border-left: 5px solid #27ae60 !important; }
    .border-left-accent { border-left: 5px solid var(--c-accent) !important; }

    /* ─── 6. MOBILE FIXES (FULL PROPER ALIGNMENT) ─── */
    @media (max-width: 768px) {
        .ledger-header-area { flex-direction: column !important; align-items: flex-start !important; gap: 12px !important; }
        .ledger-header-area .btn-brand { width: 100%; text-align: center; }

        .stat-value { font-size: 16px !important; }
        .stat-label { font-size: 9px !important; }
        .ledger-stat-card { padding: 14px 12px !important; }

        .dataTables_wrapper .row:first-child {
            display: flex !important;
            flex-direction: column !important;
            padding: 15px !important;
            gap: 12px !important;
        }

        .dataTables_length, .dataTables_filter { 
            width: 100% !important; 
            margin: 0 !important; 
            text-align: left !important; 
        }

        .dataTables_length label, .dataTables_filter label {
            display: flex !important;
            flex-direction: column !important;
            align-items: flex-start !important;
            width: 100% !important;
            gap: 5px !important;
            font-weight: 700 !important;
        }

        .dataTables_length select { width: 100% !important; height: 40px !important; margin: 0 !important; }
        .dataTables_filter input { width: 100% !important; height: 40px !important; margin: 0 !important; }

        .table-container { padding: 10px !important; }
    }

    /* ─── 7. BUTTONS & MODALS ─── */
    .btn-brand { background-color: var(--cp); color: white; border: none; }
    .btn-brand:hover { background-color: var(--cd); color: white; }
    .btn-outline-brand { background-color: transparent; color: var(--cp); border: 1px solid var(--cp); }
    .btn-outline-brand:hover { background-color: var(--cp); color: white; }

    .modal-content { border-radius: 12px !important; border: none !important; box-shadow: 0 20px 60px rgba(0,0,0,0.2) !important; }
    .modal-header { background: var(--cd) !important; color: #fff !important; }
</style>

<div class="container-fluid py-3 py-lg-4">
    
    <!-- HEADER -->
    <div class="ledger-header-area d-flex justify-content-between align-items-center">
        <div>
            <h4 class="ledger-title m-0"><i class="fas fa-users me-3"></i> CLIENT DIRECTORY</h4>
            <p class="text-muted mb-0 small ps-0 ps-md-5">Manage customer profiles and outstanding balances</p>
        </div>
        <button class="btn btn-brand fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
            <i class="fas fa-user-plus me-2"></i> NEW CLIENT
        </button>
    </div>

    <!-- METRICS -->
    <div class="row g-3 g-lg-4 mb-3">
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-brand">
                <div>
                    <div class="stat-label">TOTAL CLIENTS</div>
                    <div class="stat-value">{{ $customers->count() }}</div>
                </div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: var(--cp-xlight); color: var(--cp);">
                    <i class="fas fa-address-book"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-green">
                <div>
                    <div class="stat-label">TOTAL SPENT</div>
                    <div class="stat-value text-success">Rs. {{ number_format($customers->sum('total_spent'), 0) }}</div>
                </div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(39, 174, 96, 0.1); color: #27ae60;">
                    <i class="fas fa-shopping-bag"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="ledger-stat-card border-left-accent">
                <div>
                    <div class="stat-label">BALANCE DUE</div>
                    <div class="stat-value" style="color: var(--c-accent);">Rs. {{ number_format($customers->sum('total_due'), 0) }}</div>
                </div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(232, 67, 147, 0.1); color: var(--c-accent);">
                    <i class="fas fa-exclamation-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover w-100" id="customerTable">
                <thead>
                    <tr>
                        <th class="text-center" width="60">Sr#</th>
                        <th>Full Name</th>
                        <th>Phone Number</th>
                        <th class="text-end">Total Spent</th>
                        <th class="text-center">Balance Due</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($customers as $c)
                    <tr>
                        <td class="text-center fw-bold text-muted"></td>
                        <td class="fw-bold text-dark">{{ $c->name }}</td>
                        <td class="text-muted">{{ $c->phone ?? '—' }}</td>
                        <td class="text-end fw-bold text-dark">Rs. {{ number_format($c->total_spent, 0) }}</td>
                        <td class="text-center">
                            @if($c->total_due > 0)
                                <span class="status-badge badge-due">Rs. {{ number_format($c->total_due, 0) }}</span>
                            @else
                                <span class="status-badge badge-clear">CLEARED</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                @if($c->total_due > 0)
                                    <button class="btn btn-sm btn-brand fw-bold px-2 px-md-3" data-bs-toggle="modal" data-bs-target="#payDue{{ $c->id }}">
                                        PAY DUE
                                    </button>
                                @endif
                                <a href="{{ route('customers.show', $c->id) }}" class="btn btn-sm btn-outline-brand fw-bold px-2 px-md-3">
                                    <i class="fas fa-history me-1"></i> HISTORY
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

<!-- MODAL: ADD CUSTOMER -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('customers.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-white"><i class="fas fa-user-plus me-2"></i> Register New Client</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">Customer Full Name</label>
                    <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter name" required>
                </div>
                <div>
                    <label class="form-label fw-bold">Phone Number</label>
                    <input type="text" name="phone" class="form-control form-control-lg" placeholder="e.g. 03001234567" inputmode="numeric" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">SAVE CUSTOMER PROFILE</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: PAY DUE (UPDATED WITH CASH/ONLINE) -->
@foreach($customers as $c)
    @if($c->total_due > 0)
    <div class="modal fade" id="payDue{{ $c->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('payments.customer_pay') }}" method="POST" class="modal-content">
                @csrf
                <input type="hidden" name="customer_id" value="{{ $c->id }}">
                <div class="modal-header" style="background: var(--c-accent) !important;">
                    <h5 class="modal-title fw-bold text-white">Settle Dues: {{ $c->name }}</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4 p-3 rounded" style="background: var(--cp-xxlight); border: 1px solid var(--cn-border);">
                        <small class="text-muted text-uppercase fw-bold">Current Outstanding</small>
                        <h2 class="fw-bold mb-0" style="color: var(--c-accent);">Rs. {{ number_format($c->total_due, 0) }}</h2>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Amount to Receive (Rs.)</label>
                        <input type="number" step="0.01" name="amount_paid" class="form-control form-control-lg text-success fw-bold" max="{{ $c->total_due }}" min="0.01" required>
                    </div>
                    <div>
                        <label class="form-label fw-bold">Payment Method</label>
                        <select name="payment_method" class="form-select form-select-lg" required>
                            <option value="Cash">Cash</option>
                            <option value="Online">Online</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-lg w-100 fw-bold text-white" style="background: var(--c-accent);">CONFIRM RECEIPT</button>
                </div>
            </form>
        </div>
    </div>
    @endif
@endforeach

<script>
    @if(session('error_msg'))
        setTimeout(function() {
            Swal.fire({ icon: 'error', title: 'Duplicate Detected', text: "{{ session('error_msg') }}", confirmButtonColor: '#8E44AD' });
        }, 100);
    @endif

    function initializeCustomerTable() {
        if ($.fn.DataTable.isDataTable('#customerTable')) {
            $('#customerTable').DataTable().destroy();
        }

        var t = $('#customerTable').DataTable({
            "order": [[ 1, "asc" ]], 
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "dom": "<'row mb-0'<'col-sm-6'l><'col-sm-6 text-end'f>>rt<'row mt-3'<'col-sm-5'i><'col-sm-7 text-end'p>>",
            "language": {
                "search": "Filter Log:",
                "lengthMenu": "Show _MENU_"
            }
        });

        // Maintain Serial Numbers even after sorting/searching
        t.on('draw.dt', function () {
            var info = t.page.info();
            t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1 + info.start;
            });
        });

        t.draw();
    }

    $(document).ready(function() {
        initializeCustomerTable();
    });
</script>
@endsection