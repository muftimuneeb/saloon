@extends('layouts.admin')
@section('title', 'Package Management')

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
    #packageTable { border-collapse: collapse !important; border: 1px solid var(--cn-border) !important; width: 100% !important; }
    
    #packageTable thead th { 
        background-color: var(--cd) !important; color: #ffffff !important; 
        font-weight: 700; font-size: 13px; padding: 12px 35px 12px 15px !important; 
        border: 1px solid var(--cd-border) !important; vertical-align: middle; position: relative;
    }
    .table tbody td { padding: 12px 15px; vertical-align: middle; font-size: 13px; border: 1px solid var(--cp-xxlight); color: var(--ct-body); white-space: nowrap; }

    /* ─── 4. SEARCHABLE SERVICE SELECTION ─── */
    .service-search-wrapper { position: sticky; top: 0; z-index: 10; background: #fff; padding-bottom: 10px; }
    .service-selection-box {
        max-height: 250px; overflow-y: auto; border: 1px solid var(--cn-border);
        border-radius: 8px; background: #fff;
    }
    .service-item {
        display: flex; align-items: center; padding: 10px 15px; border-bottom: 1px solid var(--cp-xxlight); cursor: pointer;
        transition: background 0.2s;
    }
    .service-item:last-child { border-bottom: none; }
    .service-item:hover { background: var(--cp-xxlight); }
    .service-item input[type="checkbox"] { width: 18px; height: 18px; margin-right: 12px; cursor: pointer; accent-color: var(--cp); }
    .service-item label { cursor: pointer; font-weight: 700; color: var(--ct-heading); margin-bottom: 0; flex-grow: 1; font-size: 13px; display: flex; justify-content: space-between; }
    .service-item .srv-price { color: var(--cp); font-weight: 800; }

    /* ─── 5. DATATABLES UI & MOBILE GRID FIX ─── */
    .dataTables_wrapper .row:first-child { 
        background: var(--cp-xxlight) !important; padding: 15px 15px !important; 
        border: 1px solid var(--cn-border) !important; border-radius: 8px 8px 0 0 !important; margin: 0 !important;
    }
    .dataTables_length select { appearance: none !important; border: 1px solid var(--cn-border) !important; border-radius: 6px !important; padding: 4px 28px 4px 10px !important; margin: 0 8px !important; background-color: #fff !important; cursor: pointer; }
    .dataTables_filter input { border: 1px solid var(--cn-border) !important; border-radius: 6px; padding: 6px 12px; margin-left: 10px; outline: none; background: #fff; }
    .pagination .page-link { color: var(--cd); font-size: 13px; }
    .page-item.active .page-link { background-color: var(--cp) !important; border-color: var(--cp) !important; color: #fff !important; }

    @media (max-width: 768px) {
        .ledger-header-area { flex-direction: column !important; align-items: flex-start !important; gap: 12px !important; }
        .ledger-header-area .btn-brand { width: 100%; text-align: center; }
        .stat-value { font-size: 16px !important; }
        .stat-label { font-size: 9px !important; }
        .ledger-stat-card { padding: 14px 12px !important; }
        .dataTables_wrapper .row:first-child { display: flex !important; flex-direction: column !important; padding: 15px 0 !important; gap: 12px !important; }
        .dataTables_length { width: 100% !important; padding-left: 25px !important; padding-right: 15px !important; margin: 0 !important; }
        .dataTables_filter { width: 100% !important; padding-left: 12px !important; padding-right: 15px !important; margin: 0 !important; }
        .dataTables_length label, .dataTables_filter label { display: grid !important; grid-template-columns: 95px 1fr !important; align-items: center !important; width: 100% !important; margin: 0 !important; font-size: 13px !important; font-weight: 700 !important; }
        .dataTables_length select { width: 75px !important; height: 38px !important; margin: 0 !important; }
        .dataTables_filter input { width: 100% !important; height: 38px !important; margin: 0 !important; }
        .table-container { padding: 10px !important; }
    }

    /* Accents */
    .border-left-brand { border-left: 5px solid var(--cp) !important; }
    .border-left-green { border-left: 5px solid #27ae60 !important; }
    .btn-brand { background-color: var(--cp); color: white; border: none; }
    .btn-brand:hover { background-color: var(--cd); color: white; }
    .btn-outline-brand { background-color: transparent; color: var(--cp); border: 1px solid var(--cp); }
    .btn-outline-brand:hover { background-color: var(--cp); color: white; }

    /* ─── 6. MODAL STYLING ─── */
    .modal-content { border-radius: 12px !important; border: none !important; box-shadow: 0 20px 60px rgba(0,0,0,0.2) !important; }
    .modal-header { background: var(--cd) !important; color: #fff !important; border-bottom: none; }
    .modal-footer { border-top: 1px solid var(--cn-border); background: var(--cp-xxlight); }
    .form-label { font-weight: 700; color: var(--ct-heading); font-size: 13px; }
</style>

<div class="container-fluid py-3 py-lg-4">
    
    <!-- HEADER -->
    <div class="ledger-header-area d-flex justify-content-between align-items-center">
        <div>
            <h4 class="ledger-title m-0"><i class="fas fa-gift me-3"></i> SERVICE PACKAGES</h4>
            <p class="text-muted mb-0 small ps-0 ps-md-5">Bundle services with automatic price calculation</p>
        </div>
        <button class="btn btn-brand fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addP">
            <i class="fas fa-plus-circle me-2"></i> CREATE NEW PACKAGE
        </button>
    </div>

    <!-- METRICS -->
    <div class="row g-3 g-lg-4 mb-3">
        <div class="col-6">
            <div class="ledger-stat-card border-left-brand">
                <div><div class="stat-label">TOTAL PACKAGES</div><div class="stat-value">{{ $packages->count() }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: var(--cp-xlight); color: var(--cp);"><i class="fas fa-boxes"></i></div>
            </div>
        </div>
        <div class="col-6">
            <div class="ledger-stat-card border-left-green">
                <div><div class="stat-label">AVG. PRICE</div><div class="stat-value text-success">Rs. {{ number_format($packages->avg('package_price'), 0) }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(39, 174, 96, 0.1); color: #27ae60;"><i class="fas fa-tags"></i></div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover w-100" id="packageTable">
                <thead>
                    <tr>
                        <th class="text-center" width="60">Sr#</th>
                        <th>Package Name</th>
                        <th>Included Services</th>
                        <th class="text-end">Original Total</th>
                        <th class="text-end">Package Price</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($packages as $p)
                    <tr>
                        <td class="text-center fw-bold text-muted"></td>
                        <td class="fw-bold text-dark">{{ $p->name }}</td>
                        <td style="max-width: 300px; white-space: normal;">
                            @php 
                                $included = \App\Models\Service::whereIn('id', (array)$p->service_ids)->pluck('name')->toArray(); 
                            @endphp
                            <span class="small text-muted fw-bold">{{ implode(', ', $included) }}</span>
                        </td>
                        <td class="text-end">
                            <del class="text-muted small">Rs. {{ number_format($p->original_price, 0) }}</del>
                        </td>
                        <td class="text-end fw-bold text-success">
                            Rs. {{ number_format($p->package_price, 0) }}
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-brand fw-bold px-3" data-bs-toggle="modal" data-bs-target="#editP{{ $p->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('packages.destroy', $p->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger fw-bold px-3 btn-delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL: CREATE PACKAGE -->
<div class="modal fade" id="addP" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('packages.store') }}" method="POST" class="modal-content" id="formAddPackage">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-white"><i class="fas fa-gift me-2"></i> Create New Package</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label">Package Name</label>
                    <input type="text" name="name" class="form-control form-control-lg" placeholder="e.g. Wedding Special" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Services (Multiple Selection)</label>
                    <div class="service-search-wrapper">
                        <input type="text" class="form-control form-control-sm srv-search" placeholder="Search services...">
                    </div>
                    <div class="service-selection-box">
                        @foreach($services as $s)
                        <div class="service-item">
                            <input type="checkbox" name="service_ids[]" value="{{ $s->id }}" class="service-checkbox" data-price="{{ $s->price }}" id="srv_{{ $s->id }}">
                            <label for="srv_{{ $s->id }}">
                                <span>{{ $s->name }}</span>
                                <span class="srv-price">Rs. {{ number_format($s->price, 0) }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="p-3 mb-3 rounded shadow-sm" style="background: var(--cp-xxlight); border: 1px dashed var(--cp);">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="color: var(--cp);">Original Total:</span>
                        <span class="fw-bold h5 mb-0" style="color: var(--cp);">Rs. <span class="display_original">0.00</span></span>
                    </div>
                    <input type="hidden" name="original_price" class="input_original" value="0">
                </div>
                <div>
                    <label class="form-label">Discounted Package Price (Rs.)</label>
                    <input type="number" name="package_price" class="form-control form-control-lg text-success fw-bold" placeholder="0" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="confirmAddPackage()" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">SAVE PACKAGE DEAL</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: EDIT PACKAGE -->
@foreach($packages as $p)
<div class="modal fade" id="editP{{ $p->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('packages.update', $p->id) }}" method="POST" class="modal-content" id="formEditPackage{{ $p->id }}">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-white"><i class="fas fa-edit me-2"></i> Update Package Detail</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label">Package Name</label>
                    <input type="text" name="name" class="form-control form-control-lg" value="{{ $p->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Services (Multiple Selection)</label>
                    <div class="service-search-wrapper">
                        <input type="text" class="form-control form-control-sm srv-search" placeholder="Search services...">
                    </div>
                    <div class="service-selection-box">
                        @foreach($services as $s)
                        <div class="service-item">
                            <input type="checkbox" name="service_ids[]" value="{{ $s->id }}" class="service-checkbox" data-price="{{ $s->price }}" id="edit_srv_{{ $p->id }}_{{ $s->id }}" @if(in_array($s->id, (array)$p->service_ids)) checked @endif>
                            <label for="edit_srv_{{ $p->id }}_{{ $s->id }}">
                                <span>{{ $s->name }}</span>
                                <span class="srv-price">Rs. {{ number_format($s->price, 0) }}</span>
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="p-3 mb-3 rounded shadow-sm" style="background: var(--cp-xxlight); border: 1px dashed var(--cp);">
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-bold" style="color: var(--cp);">Original Total:</span>
                        <span class="fw-bold h5 mb-0" style="color: var(--cp);">Rs. <span class="display_original">{{ number_format($p->original_price, 0) }}</span></span>
                    </div>
                    <input type="hidden" name="original_price" class="input_original" value="{{ $p->original_price }}">
                </div>
                <div>
                    <label class="form-label">Discounted Package Price (Rs.)</label>
                    <input type="number" name="package_price" class="form-control form-control-lg text-success fw-bold" value="{{ $p->package_price }}" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="confirmUpdatePackage({{ $p->id }})" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">UPDATE PACKAGE DEAL</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<script>
    function initializePackageTable() {
        if ($.fn.DataTable.isDataTable('#packageTable')) { $('#packageTable').DataTable().destroy(); }
        var t = $('#packageTable').DataTable({
            "order": [[ 1, "asc" ]], 
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "dom": "<'row mb-0'<'col-sm-6'l><'col-sm-6 text-end'f>>rt<'row mt-3'<'col-sm-5'i><'col-sm-7 text-end'p>>",
            "language": { 
                "search": "Filter Packages:",
                "lengthMenu": "Show _MENU_",
                "searchPlaceholder": "Search by name..."
            }
        });

        t.on('draw.dt', function () {
            var info = t.page.info();
            t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1 + info.start;
            });
        });
        t.draw();
    }

    function calculateModalPrice(modal) {
        let total = 0;
        $(modal).find('.service-checkbox:checked').each(function() {
            total += parseFloat($(this).data('price'));
        });
        $(modal).find('.display_original').text(total.toLocaleString(undefined, {minimumFractionDigits: 0}));
        $(modal).find('.input_original').val(total);
    }

    // SWEETALERT ACTIONS
    function confirmAddPackage() {
        Swal.fire({
            title: 'Create Package?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#8E44AD',
            confirmButtonText: 'Yes, Save Deal!'
        }).then((result) => { if (result.isConfirmed) document.getElementById('formAddPackage').submit(); });
    }

    function confirmUpdatePackage(id) {
        Swal.fire({
            title: 'Update Package?',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#8E44AD',
            confirmButtonText: 'Yes, Update!'
        }).then((result) => { if (result.isConfirmed) document.getElementById('formEditPackage' + id).submit(); });
    }

    $(document).ready(function() {
        initializePackageTable();

        // Live Search for Services inside Modal
        $(document).on('keyup', '.srv-search', function() {
            var value = $(this).val().toLowerCase();
            $(this).closest('.modal-body').find(".service-item").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
        });

        $(document).on('change', '.service-checkbox', function() {
            calculateModalPrice($(this).closest('.modal'));
        });

        $('.modal').on('shown.bs.modal', function () {
            calculateModalPrice(this);
        });

        $(document).on('click', '.btn-delete', function() {
            let form = $(this).closest('form');
            Swal.fire({
                title: 'Delete Package?',
                icon: 'warning',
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