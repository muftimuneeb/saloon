@extends('layouts.admin')
@section('title', 'Service Menu')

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
    #serviceTable { border-collapse: collapse !important; border: 1px solid var(--cn-border) !important; width: 100% !important; }

    #serviceTable thead th {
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
        .ledger-header-area .btn-brand { width: 100%; text-align: center; }

        .stat-value { font-size: 16px !important; }
        .stat-label { font-size: 9px !important; }
        .ledger-stat-card { padding: 14px 12px !important; }

        .dataTables_wrapper .row:first-child {
            display: flex !important; flex-direction: column !important;
            padding: 15px 0 !important; gap: 12px !important;
        }

        /* 95px Alignment Grid Fix */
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

    /* ─── 6. STATUS BADGES & BORDERS ─── */
    .status-badge { cursor: pointer; font-weight: 700; padding: 4px 10px; border-radius: 4px; font-size: 10px; text-transform: uppercase; }
    .badge-active { background: #27ae60; color: #fff; }
    .badge-inactive { background: var(--c-accent); color: #fff; }

    .btn-brand { background-color: var(--cp); color: white; border: none; }
    .btn-brand:hover { background-color: var(--cd); color: white; }
    .btn-outline-brand { background-color: transparent; color: var(--cp); border: 1px solid var(--cp); }
    .btn-outline-brand:hover { background-color: var(--cp); color: white; }

    .border-left-brand  { border-left: 5px solid var(--cp) !important; }
    .border-left-green  { border-left: 5px solid #27ae60 !important; }
    .border-left-accent { border-left: 5px solid var(--c-accent) !important; }

    .modal-content { border-radius: 12px !important; border: none !important; box-shadow: 0 20px 60px rgba(0,0,0,0.2) !important; }
    .modal-header { background: var(--cd) !important; color: #fff !important; }
    .modal-footer { border-top: 1px solid var(--cn-border); background: var(--cp-xxlight); }
    .form-label { font-weight: 700; color: var(--ct-heading); font-size: 13px; }
</style>

<div class="container-fluid py-3 py-lg-4">
    
    <!-- HEADER -->
    <div class="ledger-header-area d-flex justify-content-between align-items-center">
        <div>
            <h4 class="ledger-title m-0"><i class="fas fa-cut me-3"></i> SERVICE MENU</h4>
            <p class="text-muted mb-0 small ps-0 ps-md-5">Manage salon services and toggle visibility</p>
        </div>
        <button class="btn btn-brand fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addServiceModal">
            <i class="fas fa-plus-circle me-2"></i> ADD NEW SERVICE
        </button>
    </div>

    <!-- METRICS -->
    <div class="row g-3 g-lg-4 mb-3">
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-brand">
                <div><div class="stat-label">TOTAL SERVICES</div><div class="stat-value">{{ $services->count() }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: var(--cp-xlight); color: var(--cp);"><i class="fas fa-list-ul"></i></div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-green">
                <div><div class="stat-label">ACTIVE</div><div class="stat-value text-success">{{ $services->where('status', 1)->count() }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(39, 174, 96, 0.1); color: #27ae60;"><i class="fas fa-check-circle"></i></div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="ledger-stat-card border-left-accent">
                <div><div class="stat-label">AVG PRICE</div><div class="stat-value" style="color: var(--c-accent);">Rs. {{ number_format($services->avg('price'), 0) }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(232, 67, 147, 0.1); color: var(--c-accent);"><i class="fas fa-tag"></i></div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover w-100" id="serviceTable">
                <thead>
                    <tr>
                        <th class="text-center" width="60">Sr#</th>
                        <th>Service Name</th>
                        <th class="text-end">Price (Rs.)</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $s)
                    <tr>
                        <td class="text-center fw-bold text-muted"></td>
                        <td class="fw-bold text-dark">{{ $s->name }}</td>
                        <td class="text-end fw-bold text-success">Rs. {{ number_format($s->price, 0) }}</td>
                        <td class="text-center">
                            @if($s->status == 1)
                                <span class="status-badge badge-active" onclick="confirmToggle({{ $s->id }}, 0, 'deactivate')">Active</span>
                            @else
                                <span class="status-badge badge-inactive" onclick="confirmToggle({{ $s->id }}, 1, 'activate')">Inactive</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-brand fw-bold px-3" data-bs-toggle="modal" data-bs-target="#editS{{ $s->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('services.destroy', $s->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger px-3 fw-bold btn-delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    <!-- MODAL: EDIT SERVICE -->
                    <div class="modal fade" id="editS{{ $s->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content">
                                <form action="{{ route('services.update', $s->id) }}" method="POST" id="formEditService{{ $s->id }}">
                                    @csrf @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title fw-bold text-white"><i class="fas fa-edit me-2"></i> Update Service Detail</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <div class="mb-3">
                                            <label class="form-label">Service Title</label>
                                            <input type="text" name="name" class="form-control form-control-lg" value="{{ $s->name }}" required>
                                        </div>
                                        <div>
                                            <label class="form-label">Price (Rs.)</label>
                                            <input type="number" name="price" class="form-control form-control-lg text-success fw-bold" value="{{ $s->price }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" onclick="confirmUpdateService({{ $s->id }})" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">SAVE CHANGES</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL: ADD SERVICE -->
<div class="modal fade" id="addServiceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('services.store') }}" method="POST" id="formAddService">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold text-white"><i class="fas fa-plus-circle me-2"></i> New Service Registration</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label">Service Title</label>
                        <input type="text" name="name" class="form-control form-control-lg" placeholder="e.g. Hair Cut" required>
                    </div>
                    <div>
                        <label class="form-label">Price (Rs.)</label>
                        <input type="number" name="price" class="form-control form-control-lg" placeholder="0" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" onclick="confirmAddService()" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">REGISTER SERVICE</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- HIDDEN STATUS FORM -->
<form id="statusForm" method="POST" style="display:none;">
    @csrf @method('PUT')
    <input type="hidden" name="status" id="statusField">
</form>

<script>
    function initializeServiceTable() {
        if ($.fn.DataTable.isDataTable('#serviceTable')) {
            $('#serviceTable').DataTable().destroy();
        }
        var t = $('#serviceTable').DataTable({
            "order": [[ 1, "asc" ]], 
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "dom": "<'row mb-0'<'col-sm-6'l><'col-sm-6 text-end'f>>rt<'row mt-3'<'col-sm-5'i><'col-sm-7 text-end'p>>",
            "language": { 
                "search": "Filter Menu:",
                "lengthMenu": "Show _MENU_",
                "searchPlaceholder": "Search services..."
            }
        });

        // Maintain row numbering
        t.on('draw.dt', function () {
            var info = t.page.info();
            t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1 + info.start;
            });
        });
        t.draw();
    }

    function confirmAddService() {
        Swal.fire({
            title: 'Register Service?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#8E44AD',
            confirmButtonText: 'Yes, Register!'
        }).then((result) => { if (result.isConfirmed) document.getElementById('formAddService').submit(); });
    }

    function confirmUpdateService(id) {
        Swal.fire({
            title: 'Save Changes?',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#8E44AD',
            confirmButtonText: 'Yes, Save!'
        }).then((result) => { if (result.isConfirmed) document.getElementById('formEditService' + id).submit(); });
    }

    window.confirmToggle = function(id, newValue, action) {
        Swal.fire({
            title: 'Change Status?', 
            text: `Do you want to ${action} this service?`, 
            icon: 'warning',
            showCancelButton: true, 
            confirmButtonColor: '#27ae60', 
            confirmButtonText: 'Yes, Change'
        }).then((result) => {
            if (result.isConfirmed) {
                let form = document.getElementById('statusForm');
                form.action = `/services/${id}`;
                document.getElementById('statusField').value = newValue;
                form.submit();
            }
        });
    };

    $(document).ready(function() {
        initializeServiceTable();
        
        $(document).on('click', '.btn-delete', function() {
            let form = $(this).closest('form');
            Swal.fire({
                title: 'Delete Service?', 
                text: "Permanently remove this from the menu?", 
                icon: 'error',
                showCancelButton: true, 
                confirmButtonColor: '#e84393', 
                confirmButtonText: 'Yes, Delete'
            }).then((result) => { if (result.isConfirmed) form.submit(); });
        });

        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Success!', text: "{{ session('success') }}", timer: 2000, showConfirmButton: false });
        @endif
    });
</script>
@endsection