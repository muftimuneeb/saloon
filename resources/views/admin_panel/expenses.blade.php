@extends('layouts.admin')
@section('title', 'Expense Management')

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
        transition: transform 0.2s;
    }
    .ledger-stat-card:hover { transform: translateY(-3px); }
    .stat-label { font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 1.2px; color: var(--ct-muted); }
    .stat-value { font-size: 24px; font-weight: 800; color: var(--ct-heading); margin-top: 5px; white-space: nowrap; }
    .stat-icon-bg { width: 48px; height: 48px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px; flex-shrink: 0; }

    /* ─── 3. FILTER CARD ─── */
    .filter-container {
        background: #fff; border-radius: 12px; padding: 25px; border: 1px solid var(--cn-border);
        margin-bottom: 25px; box-shadow: 0 4px 15px var(--cp-glow2);
    }
    .form-label-sm { font-size: 10px; font-weight: 800; color: var(--ct-muted); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; display: block; }
    .form-control-lg { border: 1px solid var(--cn-border) !important; font-size: 14px !important; border-radius: 8px !important; height: 45px !important; }
    .form-control-lg:focus { border-color: var(--cp) !important; box-shadow: 0 0 0 3px var(--cp-glow) !important; }

    /* ─── 4. TABLE STYLING ─── */
    .table-container { background: #fff; border-radius: 12px; padding: 20px; border: 1px solid var(--cn-border); box-shadow: 0 4px 15px var(--cp-glow2); }
    #expenseTable { border-collapse: collapse !important; border: 1px solid var(--cn-border) !important; width: 100% !important; }

    #expenseTable thead th {
        background-color: var(--cd) !important;
        color: #ffffff !important;
        font-weight: 700;
        font-size: 13px;
        padding: 12px 35px 12px 15px !important;
        border: 1px solid var(--cd-border) !important;
        vertical-align: middle;
        position: relative;
    }

    table.dataTable thead .sorting:before, table.dataTable thead .sorting_asc:before, table.dataTable thead .sorting_desc:before,
    table.dataTable thead .sorting:after,  table.dataTable thead .sorting_asc:after,  table.dataTable thead .sorting_desc:after {
        color: #ffffff !important; opacity: 0.8 !important; visibility: visible !important;
    }

    .table tbody td { padding: 12px 15px; vertical-align: middle; font-size: 13px; border: 1px solid var(--cp-xxlight); color: var(--ct-body); white-space: nowrap; }

    /* ─── 5. DATATABLES TOP BAR — DESKTOP ─── */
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
        border-radius: 6px;
        padding: 6px 12px;
        margin-left: 10px;
        outline: none;
        background: #fff;
    }
    .pagination .page-link { color: var(--cd); font-size: 13px; }
    .page-item.active .page-link { background-color: var(--cp) !important; border-color: var(--cp) !important; color: #fff !important; }

    /* ─── 6. MOBILE FIXES ─── */
    @media (max-width: 768px) {

        /* Header stacks vertically */
        .ledger-header-area { flex-direction: column !important; align-items: flex-start !important; gap: 12px !important; }
        .ledger-header-area .btn-brand { width: 100%; text-align: center; }

        /* Stat cards: smaller text on mobile */
        .stat-value { font-size: 16px !important; }
        .stat-label { font-size: 9px !important; }
        .ledger-stat-card { padding: 14px 12px !important; }

        /* Filter container */
        .filter-container { padding: 15px !important; }

        /* DataTables top bar: two stacked rows */
        .dataTables_wrapper .row:first-child {
            display: flex !important;
            flex-direction: column !important;
            padding: 15px 0 !important;
            gap: 12px !important;
        }

        /* ── KEY ALIGNMENT FIX ──
           Each wrapper gets its OWN padding-left so that both label texts
           ("Show" and "Filter Log:") line up perfectly at the left edge.
           "Show" is shorter so needs more left padding to visually match "Filter Log:".
           Both select and input then follow naturally in the same grid column. */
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

        /* Both labels: grid with fixed 95px first column — text col | control col */
        .dataTables_length label,
        .dataTables_filter label {
            display: grid !important;
            grid-template-columns: 95px 1fr !important;
            align-items: center !important;
            width: 100% !important;
            margin: 0 !important;
            font-size: 13px !important;
            font-weight: 700 !important;
            white-space: nowrap !important;
        }

        /* Select: compact, no extra margin */
        .dataTables_length select {
            width: 75px !important;
            height: 38px !important;
            margin: 0 !important;
            padding: 0 8px !important;
            border-radius: 6px !important;
            font-size: 13px !important;
        }

        /* Input: full width of its grid cell */
        .dataTables_filter input {
            width: 100% !important;
            height: 38px !important;
            margin: 0 !important;
            padding: 0 10px !important;
            border-radius: 6px !important;
            font-size: 13px !important;
            box-sizing: border-box !important;
        }

        /* Table scroll */
        .table-container { padding: 10px !important; }
        .table-responsive { overflow-x: auto !important; -webkit-overflow-scrolling: touch !important; }

        /* Pagination */
        .dataTables_info { font-size: 12px !important; }
        .pagination .page-link { font-size: 12px !important; padding: 5px 9px !important; }
    }

    /* Extra small phones */
    @media (max-width: 400px) {
        .stat-value { font-size: 14px !important; }
        .ledger-title { font-size: 1.1rem !important; }
    }

    /* ─── 7. MISC ─── */
    .badge-category { font-size: 10px; font-weight: 700; color: var(--cp); background: var(--cp-xlight); padding: 4px 10px; border-radius: 4px; text-transform: uppercase; }
    .btn-brand { background-color: var(--cp); color: white; border: none; }
    .btn-brand:hover { background-color: var(--cd); color: white; }
    .border-left-accent { border-left: 5px solid var(--c-accent) !important; }
    .border-left-green  { border-left: 5px solid #27ae60 !important; }
    .modal-content { border-radius: 12px !important; border: none !important; box-shadow: 0 20px 60px rgba(0,0,0,0.2) !important; }
    .modal-header { background: var(--cd) !important; color: #fff !important; }
    .note-wrapper { background: var(--cp-xxlight); border: 1px dashed var(--cn-border); border-radius: 8px; padding: 12px; }
</style>

<div class="container-fluid py-3 py-lg-4">

    <!-- HEADER -->
    <div class="ledger-header-area d-flex justify-content-between align-items-center">
        <div>
            <h4 class="ledger-title m-0"><i class="fas fa-file-invoice-dollar me-3"></i> EXPENSE MANAGEMENT</h4>
            <p class="text-muted mb-0 small ps-0 ps-md-5">Full audit trail of salon daily spending</p>
        </div>
        <button class="btn btn-brand fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addE">
            <i class="fas fa-plus-circle me-2"></i> ADD EXPENSE
        </button>
    </div>

    <!-- METRICS -->
    <div class="row g-3 g-lg-4 mb-3">
        <div class="col-6">
            <div class="ledger-stat-card border-left-accent">
                <div><div class="stat-label">TOTAL SPENT</div><div class="stat-value" style="color: var(--c-accent);">Rs. {{ number_format($expenses->sum('amount'), 0) }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(232, 67, 147, 0.1); color: var(--c-accent);"><i class="fas fa-chart-pie"></i></div>
            </div>
        </div>
        <div class="col-6">
            <div class="ledger-stat-card border-left-green">
                <div><div class="stat-label">THIS MONTH</div><div class="stat-value text-success">Rs. {{ number_format($expenses->where('expense_date', '>=', now()->startOfMonth())->sum('amount'), 0) }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(39, 174, 96, 0.1); color: #27ae60;"><i class="fas fa-calendar-alt"></i></div>
            </div>
        </div>
    </div>

    <!-- DATE FILTERS -->
    <div class="filter-container">
        <div class="row align-items-end g-3">
            <div class="col-md-4">
                <label class="form-label-sm">STARTING DATE</label>
                <input type="date" id="minDate" class="form-control form-control-lg">
            </div>
            <div class="col-md-4">
                <label class="form-label-sm">ENDING DATE</label>
                <input type="date" id="maxDate" class="form-control form-control-lg">
            </div>
            <div class="col-md-4">
                <button id="refreshReport" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">
                    <i class="fas fa-sync-alt me-2"></i> REFRESH REPORT
                </button>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover w-100" id="expenseTable">
                <thead>
                    <tr>
                        <th class="text-center" width="60">Sr#</th>
                        <th>Date</th>
                        <th>Category</th>
                        <th>Note / Description</th>
                        <th class="text-end">Amount</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($expenses as $e)
                    <tr>
                        <td class="text-center fw-bold text-muted">{{ $loop->iteration }}</td>
                        <td class="fw-bold text-dark" data-order="{{ strtotime($e->expense_date) }}">
                            {{ \Carbon\Carbon::parse($e->expense_date)->format('d-M-Y') }}
                        </td>
                        <td><span class="badge-category">{{ $e->category }}</span></td>
                        <td class="text-muted small" style="max-width: 250px; overflow: hidden; text-overflow: ellipsis;">{{ $e->note ?? '—' }}</td>
                        <td class="text-end fw-bold" style="color: var(--c-accent);">Rs. {{ number_format($e->amount, 0) }}</td>
                        <td class="text-center">
                            <form action="{{ route('expenses.destroy', $e->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL: ADD EXPENSE -->
<div class="modal fade" id="addE" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('expenses.store') }}" method="POST" class="modal-content" id="formAddExpense">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-white"><i class="fas fa-file-invoice-dollar me-2"></i> Log New Expense</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label">Category</label>
                    <select name="category" id="categorySelect" class="form-select form-select-lg" required>
                        <option value="" disabled selected>Select Category</option>
                        <option value="Rent">🏢 Rent</option>
                        <option value="Electricity">⚡ Electricity</option>
                        <option value="Water Bill">💧 Water Bill</option>
                        <option value="Product Purchase">🧴 Product Purchase</option>
                        <option value="Staff Salaries">👥 Staff Salaries</option>
                        <option value="Refreshment">☕ Refreshment</option>
                        <option value="Home">🏠 Home</option>
                        <option value="Other">📝 Other</option>
                    </select>
                </div>
                <div class="mb-3" id="otherCategoryDiv" style="display:none; border-left: 4px solid var(--c-accent); padding-left: 15px;">
                    <label class="form-label">Specify Category</label>
                    <input type="text" name="other_category_text" id="otherCategoryInput" class="form-control form-control-lg">
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-6">
                        <label class="form-label">Amount (Rs.)</label>
                        <input type="number" name="amount" class="form-control form-control-lg fw-bold text-danger" placeholder="0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Date</label>
                        <input type="date" name="expense_date" class="form-control form-control-lg" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="note-wrapper">
                    <label class="form-label mb-1">Additional Note</label>
                    <textarea name="note" rows="2" class="form-control border-0 bg-transparent p-0" placeholder="e.g. Paid to vendor..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="confirmAddExpense()" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">SAVE EXPENSE</button>
            </div>
        </form>
    </div>
</div>

<script>
    // ── SAFE INITIALIZATION ──
    // We use a named search function so it can be REMOVED when leaving this page.
    // This prevents the global $.fn.dataTable.ext.search array from accumulating
    // duplicate filters that would break DataTables on OTHER pages.
    var expenseDateFilter = function(settings, data, dataIndex) {
        // Only apply this filter to the expense table
        if (settings.nTable.id !== 'expenseTable') return true;
        var min = $('#minDate').val();
        var max = $('#maxDate').val();
        var rowDateRaw = $(settings.nTable).DataTable().row(dataIndex).node();
        if (!rowDateRaw) return true;
        var orderVal = $(rowDateRaw).find('td').eq(1).data('order');
        if (!orderVal) return true;
        var dateStr = new Date(orderVal * 1000).toISOString().split('T')[0];
        if (min === "" && max === "") return true;
        if (min === "" && dateStr <= max) return true;
        if (min <= dateStr && max === "") return true;
        if (min <= dateStr && dateStr <= max) return true;
        return false;
    };

    function initializeExpenseTable() {
        if ($.fn.DataTable.isDataTable('#expenseTable')) {
            $('#expenseTable').DataTable().destroy();
        }

        // Remove any previous instance of our filter to avoid duplicates
        var idx = $.fn.dataTable.ext.search.indexOf(expenseDateFilter);
        if (idx > -1) { $.fn.dataTable.ext.search.splice(idx, 1); }

        // Push the filter once
        $.fn.dataTable.ext.search.push(expenseDateFilter);

        var t = $('#expenseTable').DataTable({
            "order": [[ 1, "desc" ]],
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "dom": "<'row mb-0'<'col-sm-6'l><'col-sm-6 text-end'f>>rt<'row mt-3'<'col-sm-5'i><'col-sm-7 text-end'p>>",
            "language": {
                "search": "Filter Log:",
                "lengthMenu": "Show _MENU_",
                "searchPlaceholder": "Search logs..."
            }
        });

        $('#refreshReport').on('click', function() { t.draw(); });

        t.on('draw.dt', function () {
            var info = t.page.info();
            t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1 + info.start;
            });
        });

        t.draw();

        // Clean up filter when navigating away (for SPA / Livewire / Turbolinks setups)
        $(window).one('beforeunload', function() {
            var i = $.fn.dataTable.ext.search.indexOf(expenseDateFilter);
            if (i > -1) { $.fn.dataTable.ext.search.splice(i, 1); }
        });
    }

    function confirmAddExpense() {
        let form = document.getElementById('formAddExpense');
        if (!form.category.value || !form.amount.value) {
            Swal.fire('Error', 'Fill required fields', 'error');
            return;
        }
        Swal.fire({
            title: 'Confirm Expense?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#8E44AD',
            confirmButtonText: 'Yes, Record it!'
        }).then((result) => { if (result.isConfirmed) form.submit(); });
    }

    $(document).ready(function () {
        initializeExpenseTable();

        $('#categorySelect').on('change', function () {
            if ($(this).val() === 'Other') {
                $('#otherCategoryDiv').slideDown(200);
                $('#otherCategoryInput').attr('required', true).focus();
            } else {
                $('#otherCategoryDiv').slideUp(200);
                $('#otherCategoryInput').removeAttr('required').val('');
            }
        });

        $(document).on('click', '.btn-delete', function() {
            let form = $(this).closest('form');
            Swal.fire({
                title: 'Delete?',
                text: "This cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e84393',
                confirmButtonText: 'Yes, Delete'
            }).then((result) => { if (result.isConfirmed) form.submit(); });
        });
    });
    // NOTE: setTimeout(initializeExpenseTable, 400) REMOVED — it caused
    // the date filter to be pushed into the global array TWICE, breaking
    // search/filter on other DataTables pages in the admin panel.
</script>
@endsection