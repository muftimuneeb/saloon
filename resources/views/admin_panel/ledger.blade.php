@extends('layouts.admin')
@section('title', 'Master Cash Ledger')

@section('content')
<link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

<style>
    /* ─── 1. LAYOUT & HEADING (MATCHED) ─── */
    .ledger-header-area { margin-bottom: 25px; }
    .ledger-title { color: var(--ct-heading); font-weight: 800; font-size: 1.5rem; display: flex; align-items: center; }
    .ledger-title i { color: var(--cp) !important; }

    /* ─── 2. PREMIUM METRIC CARDS (MATCHED) ─── */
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

    /* ─── 3. TABLE STYLING (MATCHED) ─── */
    .table-container { background: #fff; border-radius: 12px; padding: 20px; border: 1px solid var(--cn-border); box-shadow: 0 4px 15px var(--cp-glow2); margin-top: 25px; }
    #ledgerTable { border-collapse: collapse !important; border: 1px solid var(--cn-border) !important; width: 100% !important; }

    #ledgerTable thead th {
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

    /* ─── 4. DATATABLES UI (MATCHED) ─── */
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

    /* ─── 5. MOBILE FIXES (PREMIUM GRID LOGIC) ─── */
    @media (max-width: 768px) {
        .ledger-header-area { flex-direction: column !important; align-items: flex-start !important; gap: 12px !important; }
        .ledger-header-area .btn { width: 100%; text-align: center; }

        .stat-value { font-size: 16px !important; }
        .stat-label { font-size: 9px !important; }
        .ledger-stat-card { padding: 14px 12px !important; }

        .dataTables_wrapper .row:first-child {
            display: flex !important;
            flex-direction: column !important;
            padding: 15px 0 !important;
            gap: 12px !important;
        }

        .dataTables_length { width: 100% !important; padding-left: 25px !important; padding-right: 15px !important; margin: 0 !important; }
        .dataTables_filter { width: 100% !important; padding-left: 12px !important; padding-right: 15px !important; margin: 0 !important; }

        .dataTables_length label, .dataTables_filter label {
            display: grid !important;
            grid-template-columns: 95px 1fr !important;
            align-items: center !important;
            width: 100% !important;
            margin: 0 !important;
            font-size: 13px !important;
            font-weight: 700 !important;
        }

        .dataTables_length select { width: 75px !important; height: 38px !important; margin: 0 !important; }
        .dataTables_filter input { width: 100% !important; height: 38px !important; margin: 0 !important; }

        .table-container { padding: 10px !important; }
    }

    /* ─── 6. BADGES & PILLS ─── */
    .staff-badge { font-size: 11px; font-weight: 700; color: var(--cp); background: var(--cp-xlight); padding: 5px 10px; border-radius: 6px; display: inline-flex; align-items: center; gap: 6px; }
    .staff-badge.is-admin { color: #6c757d; background: #f0f0f0; }
    .badge-inflow  { background: #27ae60; color: #fff; font-weight: 700; padding: 4px 10px; border-radius: 4px; font-size: 10px; text-transform: uppercase; }
    .badge-outflow { background: var(--c-accent); color: #fff; font-weight: 700; padding: 4px 10px; border-radius: 4px; font-size: 10px; text-transform: uppercase; }
    
    .cat-wrap { display: flex; flex-direction: column; gap: 3px; }
    .cat-name  { font-weight: 700; font-size: 12px; color: var(--ct-body); }
    .pay-pill  { display: inline-flex; align-items: center; gap: 4px; font-size: 10px; font-weight: 700; padding: 2px 8px; border-radius: 20px; width: fit-content; }
    .pay-pill.pay-cash    { background: rgba(39,174,96,0.12); color: #27ae60; }
    .pay-pill.pay-online  { background: rgba(52,152,219,0.12); color: #2980b9; }

    .btn-brand { background-color: var(--cp); color: white; border: none; }
    .btn-brand:hover { background-color: var(--cd); color: white; }
    .border-left-brand  { border-left: 5px solid var(--cp) !important; }
    .border-left-green  { border-left: 5px solid #27ae60 !important; }
    .border-left-accent { border-left: 5px solid var(--c-accent) !important; }
</style>

<div class="container-fluid py-3 py-lg-4">

    <!-- HEADING -->
    <div class="ledger-header-area d-flex justify-content-between align-items-center">
        <div>
            <h4 class="ledger-title m-0"><i class="fas fa-university me-3"></i> MASTER CASH LEDGER</h4>
            <p class="text-muted mb-0 small ps-0 ps-md-5">Complete audit trail with Staff Accountability</p>
        </div>
        <button onclick="location.reload()" class="btn btn-brand fw-bold px-4 shadow-sm">
            <i class="fas fa-sync-alt me-2"></i> REFRESH DATA
        </button>
    </div>

    <!-- METRICS -->
    <div class="row g-3 g-lg-4 mb-2">
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-brand">
                <div><div class="stat-label">BALANCE</div><div class="stat-value">Rs. {{ number_format($current_balance, 0) }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: var(--cp-xlight); color: var(--cp);"><i class="fas fa-wallet"></i></div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-green">
                <div><div class="stat-label">INCOME</div><div class="stat-value text-success">Rs. {{ number_format($total_in, 0) }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(39,174,96,0.1); color: #27ae60;"><i class="fas fa-arrow-down"></i></div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="ledger-stat-card border-left-accent">
                <div><div class="stat-label">EXPENSE</div><div class="stat-value" style="color: var(--c-accent);">Rs. {{ number_format($total_out, 0) }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(232,67,147,0.1); color: var(--c-accent);"><i class="fas fa-arrow-up"></i></div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover w-100" id="ledgerTable">
                <thead>
                    <tr>
                        <th class="text-center" width="70">Sr#</th>
                        <th>Date</th>
                        <th class="text-center">Type</th>
                        <th>Category</th>
                        <th>Processed By</th>
                        <th>Description</th>
                        <th class="text-end">Amount</th>
                        <th class="text-end">Running Bal.</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ledger as $entry)
                    @php
                        $staffName = $entry->resolved_staff ?? 'Admin';
                        $isAdmin   = (strtolower($staffName) === 'admin');
                        $rawDate   = \Carbon\Carbon::parse($entry->date);
                        $pm        = strtolower($entry->resolved_payment_method ?? '');
                        
                        if (str_contains($pm, 'cash')) {
                            $pillClass = 'pay-cash'; $pillIcon = 'fas fa-money-bill-wave'; $pillLabel = 'Cash';
                        } else {
                            $pillClass = 'pay-online'; $pillIcon = 'fas fa-mobile-alt'; $pillLabel = $pm ?: 'Digital';
                        }
                    @endphp
                    <tr>
                        <td class="text-center fw-bold text-muted"></td>
                        <td class="fw-bold text-dark" data-order="{{ $rawDate->timestamp }}">
                            {{ $rawDate->format('d-M-Y') }}
                        </td>
                        <td class="text-center">
                            <span class="badge {{ $entry->type == 'in' ? 'badge-inflow' : 'badge-outflow' }}">
                                {{ $entry->type == 'in' ? 'INFLOW' : 'OUTFLOW' }}
                            </span>
                        </td>
                        <td>
                            <div class="cat-wrap">
                                <span class="cat-name">{{ $entry->category }}</span>
                                <span class="pay-pill {{ $pillClass }}">
                                    <i class="{{ $pillIcon }}"></i> {{ $pillLabel }}
                                </span>
                            </div>
                        </td>
                        <td>
                            <span class="staff-badge {{ $isAdmin ? 'is-admin' : '' }}">
                                <i class="fas fa-user-circle"></i> {{ $staffName }}
                            </span>
                        </td>
                        <td class="small text-muted" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis;">
                            {{ $entry->description }}
                        </td>
                        <td class="text-end fw-bold {{ $entry->type == 'in' ? 'text-success' : 'text-danger' }}">
                            {{ $entry->type == 'in' ? '+' : '-' }} {{ number_format($entry->amount, 0) }}
                        </td>
                        <td class="text-end fw-bold bg-light">
                            {{ number_format($entry->running_balance, 0) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function initializeLedgerTable() {
        if ($.fn.DataTable.isDataTable('#ledgerTable')) {
            $('#ledgerTable').DataTable().destroy();
        }

        var t = $('#ledgerTable').DataTable({
            "order": [[ 1, "desc" ]], // Newest entries at the top by date
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "dom": "<'row mb-0'<'col-sm-6'l><'col-sm-6 text-end'f>>rt<'row mt-3'<'col-sm-5'i><'col-sm-7 text-end'p>>",
            "language": {
                "search": "Filter Ledger:",
                "lengthMenu": "Show _MENU_",
                "searchPlaceholder": "Search ledger..."
            }
        });

        // Maintain row numbering after search/sort
        t.on('draw.dt', function () {
            var info = t.page.info();
            t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1 + info.start;
            });
        });

        t.draw();
    }

    $(document).ready(function () {
        initializeLedgerTable();
    });
</script>
@endsection