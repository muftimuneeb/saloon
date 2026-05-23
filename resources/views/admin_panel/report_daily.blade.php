@extends('layouts.admin')
@section('title', 'Financial Report Center')

@section('content')
<style>
    /* ─── 1. LAYOUT & HEADING ─── */
    .ledger-header-area { margin-bottom: 25px; }
    .ledger-title { color: var(--ct-heading); font-weight: 800; font-size: 1.5rem; display: flex; align-items: center; }
    .ledger-title i { color: var(--cp) !important; }

    /* ─── 2. PREMIUM METRIC CARDS ─── */
    .ledger-stat-card {
        background: var(--cn-card); border-radius: 12px; padding: 22px; border: 1px solid var(--cn-border);
        display: flex; align-items: center; justify-content: space-between;
        box-shadow: 0 4px 15px var(--cp-glow2); height: 100%;
    }
    .stat-label { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.2px; color: var(--ct-muted); }
    .stat-value { font-size: 22px; font-weight: 800; color: var(--ct-heading); margin-top: 5px; white-space: nowrap; }
    .stat-icon-bg { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }

    /* ─── 3. FILTER CARD ─── */
    .filter-container {
        background: #fff; border-radius: 12px; padding: 25px; border: 1px solid var(--cn-border);
        margin-bottom: 25px; box-shadow: 0 4px 15px var(--cp-glow2);
    }
    .form-label-sm { font-size: 10px; font-weight: 800; color: var(--ct-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; display: block; }
    .form-control-lg { border: 1px solid var(--cn-border) !important; font-size: 14px !important; border-radius: 8px !important; }
    .form-control-lg:focus { border-color: var(--cp) !important; box-shadow: 0 0 0 3px var(--cp-glow) !important; }

    /* ─── 4. TABLE STYLING ─── */
    .table-container { background: #fff; border-radius: 12px; padding: 20px; border: 1px solid var(--cn-border); box-shadow: 0 4px 15px var(--cp-glow2); }
    #reportTable { border-collapse: collapse !important; border: 1px solid var(--cn-border) !important; width: 100% !important; }

    #reportTable thead th {
        background-color: var(--cd) !important; color: #ffffff !important;
        font-weight: 700; font-size: 13px; padding: 12px 15px !important;
        border: 1px solid var(--cd-border) !important; vertical-align: middle;
        position: relative;
    }

    table.dataTable thead .sorting:before, table.dataTable thead .sorting_asc:before, table.dataTable thead .sorting_desc:before,
    table.dataTable thead .sorting:after, table.dataTable thead .sorting_asc:after, table.dataTable thead .sorting_desc:after {
        color: #ffffff !important; opacity: 0.3 !important; visibility: visible !important;
    }
    table.dataTable thead .sorting_asc:before, table.dataTable thead .sorting_desc:after {
        opacity: 1 !important;
    }

    .table tbody td { padding: 12px 15px; vertical-align: middle; font-size: 13px; border: 1px solid var(--cp-xxlight); color: var(--ct-body); }

    /* TYPE BADGES */
    .badge-inflow  { background: #27ae60; color: #fff; font-weight: 700; padding: 4px 10px; border-radius: 4px; font-size: 10px; text-transform: uppercase; }
    .badge-outflow { background: var(--c-accent); color: #fff; font-weight: 700; padding: 4px 10px; border-radius: 4px; font-size: 10px; text-transform: uppercase; }

    /* ─── 5. DATATABLES UI — DESKTOP ─── */
    .dataTables_wrapper .row:first-child {
        background: var(--cp-xxlight) !important; padding: 15px !important;
        border: 1px solid var(--cn-border) !important; border-radius: 8px 8px 0 0 !important; margin: 0 !important;
    }
    .dataTables_length select {
        appearance: none !important;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%238E44AD' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14 2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E") !important;
        background-repeat: no-repeat !important; background-position: right 8px center !important;
        background-size: 12px !important; border: 1px solid var(--cn-border) !important;
        border-radius: 6px !important; padding: 4px 28px 4px 10px !important;
        margin: 0 8px !important; background-color: #fff !important; cursor: pointer;
    }
    .dataTables_filter input {
        border: 1px solid var(--cn-border) !important; border-radius: 6px; padding: 6px 12px;
        margin-left: 10px; width: 220px; background: #fff; outline: none;
    }
    .pagination .page-link { color: var(--cd); font-size: 13px; }
    .page-item.active .page-link { background-color: var(--cp) !important; border-color: var(--cp) !important; color: #fff !important; }

    /* Accents */
    .border-left-brand  { border-left: 5px solid var(--cp) !important; }
    .border-left-green  { border-left: 5px solid #27ae60 !important; }
    .border-left-accent { border-left: 5px solid var(--c-accent) !important; }
    .btn-brand { background-color: var(--cp); color: white; border: none; }
    .btn-brand:hover { background-color: var(--cd); color: white; }
    .btn-outline-brand { background-color: transparent; color: var(--cp); border: 1px solid var(--cp); }
    .btn-outline-brand:hover { background-color: var(--cp); color: white; }

    /* ─── 6. MOBILE FIXES ─── */
    @media (max-width: 768px) {

        /* CHANGE 1: Header stacks vertically, Export PDF button goes full width */
        .ledger-header-area {
            flex-direction: column !important;
            align-items: flex-start !important;
            gap: 12px !important;
        }
        .ledger-header-area .btn-outline-brand { width: 100%; text-align: center; }

        /* CHANGE 2: Subtitle ps-5 causes overflow on mobile — removed on small screens */
        .ledger-header-area p { padding-left: 0 !important; }

        /* CHANGE 3: 4 cards in col-md-3 = all 4 squished in one row on mobile.
           col-6 col-md-3 gives a clean 2x2 grid on mobile */
        .stat-value { font-size: 14px !important; white-space: nowrap !important; }
        .stat-label { font-size: 9px !important; }
        .ledger-stat-card { padding: 12px 10px !important; }
        /* Hide icons on very small screens to give more room to numbers */
        .stat-icon-bg { display: none !important; }

        /* CHANGE 4: Filter container tighter padding */
        .filter-container { padding: 15px !important; }

        /* CHANGE 5: DataTables top bar — two clean stacked rows */
        .dataTables_wrapper .row:first-child {
            display: flex !important;
            flex-direction: column !important;
            padding: 15px 0 !important;
            gap: 12px !important;
        }

        /* CHANGE 6: Individual padding-left per wrapper so label texts align.
           "Show" (short) gets more left padding to visually match "Filter Results:" */
        .dataTables_length {
            width: 100% !important;
            padding-left: 25px !important;
            padding-right: 15px !important;
            margin: 0 !important;
        }
        .dataTables_filter {
            width: 100% !important;
            padding-left: 12px !important;
            padding-right: 15px !important;
            margin: 0 !important;
        }

        /* CHANGE 7: Grid layout on both labels.
           115px first col (wider than expense's 95px) to fit "Filter Results:" text */
        .dataTables_length label,
        .dataTables_filter label {
            display: grid !important;
            grid-template-columns: 115px 1fr !important;
            align-items: center !important;
            width: 100% !important;
            margin: 0 !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
        }

        /* CHANGE 8: Select compact, no extra margin */
        .dataTables_length select {
            width: 75px !important;
            height: 38px !important;
            margin: 0 !important;
            padding: 0 8px !important;
            border-radius: 6px !important;
            font-size: 13px !important;
        }

        /* CHANGE 9: Filter input — remove hardcoded 220px width, fill grid cell */
        .dataTables_filter input {
            width: 100% !important;
            height: 38px !important;
            margin: 0 !important;
            padding: 0 10px !important;
            border-radius: 6px !important;
            font-size: 13px !important;
            box-sizing: border-box !important;
        }

        /* CHANGE 10: Table scroll + tighter padding */
        .table-container { padding: 10px !important; }
        .table-responsive { overflow-x: auto !important; -webkit-overflow-scrolling: touch !important; }

        /* Pagination */
        .dataTables_info { font-size: 12px !important; }
        .pagination .page-link { font-size: 12px !important; padding: 5px 9px !important; }
    }

    /* Extra small phones */
    @media (max-width: 400px) {
        .ledger-title { font-size: 1.1rem !important; }
        .stat-value { font-size: 12px !important; }
    }
</style>

<div class="container-fluid py-3 py-lg-4">

    <!-- HEADER -->
    <div class="ledger-header-area d-flex justify-content-between align-items-center">
        <div>
            <h4 class="ledger-title m-0"><i class="fas fa-chart-pie me-3"></i> FINANCIAL REPORT CENTER</h4>
            {{-- CHANGE 2: ps-0 ps-md-5 — removes left padding on mobile to prevent overflow --}}
            <p class="text-muted mb-0 small ps-0 ps-md-5">Full ledger analysis of all cash inflows and outflows</p>
        </div>
        <a href="{{ route('reports.pdf', ['start_date' => $start_date, 'end_date' => $end_date]) }}"
           target="_blank" class="btn btn-outline-brand fw-bold px-4 shadow-sm">
            <i class="fas fa-file-pdf me-2 text-danger"></i> EXPORT TO PDF
        </a>
    </div>

    <!-- FILTERS -->
    <div class="filter-container">
        <form action="{{ route('reports.daily') }}" method="GET" class="row align-items-end g-3">
            <div class="col-md-4">
                <label class="form-label-sm">STARTING DATE</label>
                <input type="date" name="start_date" class="form-control form-control-lg" value="{{ $start_date }}">
            </div>
            <div class="col-md-4">
                <label class="form-label-sm">ENDING DATE</label>
                <input type="date" name="end_date" class="form-control form-control-lg" value="{{ $end_date }}">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">
                    <i class="fas fa-sync-alt me-2"></i> REFRESH REPORT
                </button>
            </div>
        </form>
    </div>

    <!-- SUMMARY METRICS -->
    {{-- CHANGE 3: col-6 col-md-3 = 2x2 grid on mobile instead of 4-in-a-row --}}
    <div class="row g-3 g-lg-4 mb-4">
        <div class="col-6 col-md-3">
            <div class="ledger-stat-card border-left-brand">
                <div>
                    <div class="stat-label">OPENING BAL.</div>
                    <div class="stat-value">Rs. {{ number_format($opening_balance, 2) }}</div>
                </div>
                <div class="stat-icon-bg shadow-sm" style="background: var(--cp-xlight); color: var(--cp);"><i class="fas fa-door-open"></i></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="ledger-stat-card border-left-green">
                <div>
                    <div class="stat-label">TOTAL INCOME</div>
                    <div class="stat-value text-success">Rs. {{ number_format($total_in, 2) }}</div>
                </div>
                <div class="stat-icon-bg shadow-sm" style="background: rgba(39, 174, 96, 0.1); color: #27ae60;"><i class="fas fa-arrow-down"></i></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="ledger-stat-card border-left-accent">
                <div>
                    <div class="stat-label">TOTAL EXPENSE</div>
                    <div class="stat-value text-danger">Rs. {{ number_format($total_out, 2) }}</div>
                </div>
                <div class="stat-icon-bg shadow-sm" style="background: rgba(232, 67, 147, 0.1); color: var(--c-accent);"><i class="fas fa-arrow-up"></i></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="ledger-stat-card border-left-brand" style="border-left-color: #3498db !important;">
                <div>
                    <div class="stat-label">NET PERFORMANCE</div>
                    <div class="stat-value" style="color: #3498db;">Rs. {{ number_format($net_change, 2) }}</div>
                </div>
                <div class="stat-icon-bg shadow-sm" style="background: rgba(52, 152, 219, 0.1); color: #3498db;"><i class="fas fa-balance-scale"></i></div>
            </div>
        </div>
    </div>

    <!-- TRANSACTION TABLE -->
    <div class="table-container shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover w-100" id="reportTable">
                <thead>
                    <tr>
                        <th class="text-center" width="60">Sr#</th>
                        <th width="110">Date</th>
                        <th>Category</th>
                        <th>Description</th>
                        <th class="text-center">Type</th>
                        <th class="text-end">Amount</th>
                        <th class="text-end">Running Bal.</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transactions as $t)
                    @php $rawDate = \Carbon\Carbon::parse($t->date); @endphp
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td class="fw-bold text-muted" data-order="{{ $rawDate->timestamp }}">
                            {{ $rawDate->format('d-M-Y') }}
                        </td>
                        <td class="fw-bold text-dark">{{ $t->category }}</td>
                        <td class="small text-muted">{{ $t->description }}</td>
                        <td class="text-center">
                            <span class="{{ $t->type == 'in' ? 'badge-inflow' : 'badge-outflow' }}">{{ strtoupper($t->type) }}</span>
                        </td>
                        <td class="text-end fw-bold {{ $t->type == 'in' ? 'text-success' : 'text-danger' }}">
                            {{ $t->type == 'in' ? '+' : '-' }} Rs. {{ number_format($t->amount, 2) }}
                        </td>
                        <td class="text-end fw-bold bg-light">
                            Rs. {{ number_format($t->running_balance, 2) }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function initializeReportTable() {
        if ($.fn.DataTable.isDataTable('#reportTable')) {
            $('#reportTable').DataTable().destroy();
        }

        var t = $('#reportTable').DataTable({
            "order": [[ 1, "asc" ]],
            "pageLength": 25,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            "dom": "<'row mb-0'<'col-sm-6'l><'col-sm-6 text-end'f>>rt<'row mt-3'<'col-sm-5'i><'col-sm-7 text-end'p>>",
            "language": {
                "search": "Filter Results:",
                "lengthMenu": "Show _MENU_",
                "searchPlaceholder": "Search transactions..."
            }
        });

        // Sr# stays sequential after sort/search
        t.on('order.dt search.dt', function () {
            t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1;
            });
        }).draw();
    }

    $(document).ready(function () {
        initializeReportTable();
    });
</script>
@endsection