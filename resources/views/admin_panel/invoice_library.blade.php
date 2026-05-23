@extends('layouts.admin')
@section('title', 'Invoice Archive')

@section('content')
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
    #invoiceTable { border-collapse: collapse !important; border: 1px solid var(--cn-border) !important; width: 100% !important; }

    #invoiceTable thead th {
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

    /* ─── 4. DATATABLES UI (MATCHED) ─── */
    .dataTables_wrapper .row:first-child {
        background: var(--cp-xxlight) !important;
        padding: 15px !important;
        border: 1px solid var(--cn-border) !important;
        border-radius: 8px 8px 0 0 !important;
        margin: 0 !important;
    }
    .dataTables_length select {
        appearance: none !important; border: 1px solid var(--cn-border) !important;
        border-radius: 6px !important; padding: 4px 28px 4px 10px !important;
        margin: 0 8px !important; background-color: #fff !important; cursor: pointer;
    }
    .dataTables_filter input {
        border: 1px solid var(--cn-border) !important; border-radius: 6px;
        padding: 6px 12px; margin-left: 10px; outline: none; background: #fff;
    }
    .pagination .page-link { color: var(--cd); font-size: 13px; }
    .page-item.active .page-link { background-color: var(--cp) !important; border-color: var(--cp) !important; color: #fff !important; }

    /* ─── 5. MOBILE FIXES (PREMIUM GRID LOGIC) ─── */
    @media (max-width: 768px) {
        .ledger-header-area { flex-direction: column !important; align-items: flex-start !important; gap: 12px !important; }
        .ledger-header-area .ps-5 { padding-left: 0 !important; }
        
        .stat-value { font-size: 16px !important; }
        .stat-label { font-size: 9px !important; }
        .ledger-stat-card { padding: 14px 12px !important; }

        .dataTables_wrapper .row:first-child {
            display: flex !important; flex-direction: column !important;
            padding: 15px 0 !important; gap: 12px !important;
        }

        /* The 95px Alignment Grid Fix */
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

    /* ─── 6. STATUS BADGES & MISC ─── */
    .status-badge { font-weight: 700; padding: 5px 12px; border-radius: 6px; font-size: 11px; text-transform: uppercase; display: inline-block; }
    .badge-paid    { background: #dcfce7; color: #15803d; border: 1px solid #15803d; }
    .badge-pending { background: #fee2e2; color: #b91c1c; border: 1px solid #b91c1c; }

    .border-left-brand  { border-left: 5px solid var(--cp) !important; }
    .border-left-green  { border-left: 5px solid #27ae60 !important; }
    .border-left-accent { border-left: 5px solid var(--c-accent) !important; }
    
    .invoice-no { color: var(--cp); font-weight: 700; }
    .btn-view-pdf { background: var(--cp-xlight); color: var(--cp); border: 1px solid var(--cp); transition: 0.2s; font-size: 12px; }
    .btn-view-pdf:hover { background: var(--cp); color: #fff; }
</style>

<div class="container-fluid py-3 py-lg-4">

    <!-- HEADER -->
    <div class="ledger-header-area d-flex justify-content-between align-items-center">
        <div>
            <h4 class="ledger-title m-0"><i class="fas fa-folder-open me-3"></i> INVOICE ARCHIVE</h4>
            <p class="text-muted mb-0 small ps-0 ps-md-5">Digital library of all generated bills and payment records</p>
        </div>
    </div>

    <!-- METRICS -->
    <div class="row g-3 g-lg-4 mb-3">
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-brand">
                <div>
                    <div class="stat-label">TOTAL ARCHIVED</div>
                    <div class="stat-value">{{ count($invoices) }}</div>
                </div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: var(--cp-xlight); color: var(--cp);">
                    <i class="fas fa-file-invoice"></i>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-green">
                <div>
                    <div class="stat-label">TOTAL BILLED</div>
                    <div class="stat-value text-success">Rs. {{ number_format($invoices->sum('total_amount'), 0) }}</div>
                </div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(39, 174, 96, 0.1); color: #27ae60;">
                    <i class="fas fa-check-circle"></i>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="ledger-stat-card border-left-accent">
                <div>
                    <div class="stat-label">PENDING DUES</div>
                    <div class="stat-value" style="color: var(--c-accent);">Rs. {{ number_format($invoices->sum('due_amount'), 0) }}</div>
                </div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(232, 67, 147, 0.1); color: var(--c-accent);">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover w-100" id="invoiceTable">
                <thead>
                    <tr>
                        <th class="text-center" width="60">Sr#</th>
                        <th>Invoice No</th>
                        <th>Customer Name</th>
                        <th>Billing Date</th>
                        <th class="text-end">Total Amount</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($invoices->sortByDesc('created_at') as $inv)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td class="invoice-no">{{ $inv->invoice_no }}</td>
                        <td class="fw-bold" style="color: var(--ct-heading);">{{ $inv->customer->name ?? 'N/A' }}</td>
                        <td data-order="{{ strtotime($inv->created_at) }}">
                            {{ \Carbon\Carbon::parse($inv->created_at)->format('d-M-Y') }}
                        </td>
                        <td class="text-end fw-bold" style="color: var(--ct-heading);">Rs. {{ number_format($inv->total_amount, 0) }}</td>
                        <td class="text-center">
                            @if($inv->due_amount > 0)
                                <span class="status-badge badge-pending">Pending</span>
                            @else
                                <span class="status-badge badge-paid">Paid</span>
                            @endif
                        </td>
                        <td class="text-center">
                            @php
                                $filePath = storage_path('app/public/invoices/' . $inv->invoice_no . '.pdf');
                            @endphp
                            @if(file_exists($filePath))
                                <a href="{{ asset('storage/invoices/' . $inv->invoice_no . '.pdf') }}"
                                   target="_blank"
                                   class="btn btn-sm btn-view-pdf fw-bold px-3 shadow-sm">
                                    <i class="fas fa-file-pdf me-1"></i> VIEW PDF
                                </a>
                            @else
                                <span class="text-muted small fst-italic">No PDF Found</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function initializeInvoiceTable() {
        if ($.fn.DataTable.isDataTable('#invoiceTable')) {
            $('#invoiceTable').DataTable().destroy();
        }

        var t = $('#invoiceTable').DataTable({
            "order": [[ 3, "desc" ]], // Order by Billing Date (index 3) descending
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "dom": "<'row mb-0'<'col-sm-6'l><'col-sm-6 text-end'f>>rt<'row mt-3'<'col-sm-5'i><'col-sm-7 text-end'p>>",
            "language": {
                "search": "Filter Archive:",
                "lengthMenu": "Show _MENU_",
                "searchPlaceholder": "Search archive..."
            }
        });

        // Ensure row numbering (Sr#) stays correct even after sorting/filtering
        t.on('draw.dt', function () {
            var info = t.page.info();
            t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1 + info.start;
            });
        });

        t.draw();
    }

    $(document).ready(function() {
        initializeInvoiceTable();
    });
</script>
@endsection