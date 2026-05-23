@extends('layouts.admin')
@section('title', 'Inventory Management')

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
    #productTable { border-collapse: collapse !important; border: 1px solid var(--cn-border) !important; width: 100% !important; }

    #productTable thead th {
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
    .status-badge { font-weight: 700; padding: 4px 10px; border-radius: 4px; font-size: 10px; text-transform: uppercase; }
    .badge-instock { background: #27ae60; color: #fff; }
    .badge-lowstock { background: var(--c-accent); color: #fff; }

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
            <h4 class="ledger-title m-0"><i class="fas fa-boxes me-3"></i> INVENTORY & PRODUCTS</h4>
            <p class="text-muted mb-0 small ps-0 ps-md-5">Manage salon retail products and stock levels</p>
        </div>
        <button class="btn btn-brand fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addProduct">
            <i class="fas fa-plus-circle me-2"></i> ADD NEW PRODUCT
        </button>
    </div>

    <!-- METRICS -->
    <div class="row g-3 g-lg-4 mb-3">
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-brand">
                <div><div class="stat-label">TOTAL PRODUCTS</div><div class="stat-value">{{ $products->count() }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: var(--cp-xlight); color: var(--cp);"><i class="fas fa-tag"></i></div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-accent">
                <div><div class="stat-label">LOW STOCK</div><div class="stat-value text-danger">{{ $products->where('stock_quantity', '<=', 5)->count() }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(232, 67, 147, 0.1); color: var(--c-accent);"><i class="fas fa-exclamation-triangle"></i></div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="ledger-stat-card border-left-green">
                <div><div class="stat-label">INVENTORY VALUE</div><div class="stat-value text-success">Rs. {{ number_format($products->sum(fn($p) => $p->price * $p->stock_quantity), 0) }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(39, 174, 96, 0.1); color: #27ae60;"><i class="fas fa-coins"></i></div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover w-100" id="productTable">
                <thead>
                    <tr>
                        <th class="text-center" width="60">Sr#</th>
                        <th>Product Name</th>
                        <th class="text-end">Price (Rs.)</th>
                        <th class="text-center">Current Stock</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                    <tr>
                        <td class="text-center fw-bold text-muted"></td>
                        <td class="fw-bold text-dark">{{ $product->name }}</td>
                        <td class="text-end fw-bold text-success">Rs. {{ number_format($product->price, 0) }}</td>
                        <td class="text-center fw-bold text-dark">{{ $product->stock_quantity }}</td>
                        <td class="text-center">
                            @if($product->stock_quantity <= 5)
                                <span class="status-badge badge-lowstock">Low Stock</span>
                            @else
                                <span class="status-badge badge-instock">In Stock</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-brand fw-bold px-3" data-bs-toggle="modal" data-bs-target="#editProduct{{ $product->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger px-3 fw-bold btn-delete">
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

<!-- MODAL: ADD PRODUCT -->
<div class="modal fade" id="addProduct" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('products.store') }}" method="POST" class="modal-content" id="formAddProduct">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-white"><i class="fas fa-plus-circle me-2"></i> Register New Product</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control form-control-lg" placeholder="e.g. Hair Wax" required>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label">Price (Rs.)</label>
                        <input type="number" step="0.01" name="price" class="form-control form-control-lg" placeholder="0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Initial Stock</label>
                        <input type="number" name="stock_quantity" class="form-control form-control-lg" placeholder="0" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="confirmAdd()" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">SAVE TO INVENTORY</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: EDIT PRODUCT -->
@foreach($products as $product)
<div class="modal fade" id="editProduct{{ $product->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('products.update', $product->id) }}" method="POST" class="modal-content" id="formEditProduct{{ $product->id }}">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-white"><i class="fas fa-edit me-2"></i> Update Inventory Item</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control form-control-lg" value="{{ $product->name }}" required>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label">Price (Rs.)</label>
                        <input type="number" step="0.01" name="price" class="form-control form-control-lg text-success fw-bold" value="{{ $product->price }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Stock Level</label>
                        <input type="number" name="stock_quantity" class="form-control form-control-lg fw-bold" value="{{ $product->stock_quantity }}" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="confirmUpdate({{ $product->id }})" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">UPDATE PRODUCT</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<script>
    function initializeProductTable() {
        if ($.fn.DataTable.isDataTable('#productTable')) {
            $('#productTable').DataTable().destroy();
        }
        var t = $('#productTable').DataTable({
            "order": [[ 1, "asc" ]], 
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "dom": "<'row mb-0'<'col-sm-6'l><'col-sm-6 text-end'f>>rt<'row mt-3'<'col-sm-5'i><'col-sm-7 text-end'p>>",
            "language": { 
                "search": "Filter Inventory:",
                "lengthMenu": "Show _MENU_",
                "searchPlaceholder": "Search products..."
            }
        });

        // Row numbering reassignment
        t.on('draw.dt', function () {
            var info = t.page.info();
            t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1 + info.start;
            });
        });
        t.draw();
    }

    function confirmAdd() {
        Swal.fire({
            title: 'Add to Inventory?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#8E44AD',
            confirmButtonText: 'Yes, Save it!'
        }).then((result) => { if (result.isConfirmed) document.getElementById('formAddProduct').submit(); });
    }

    function confirmUpdate(id) {
        Swal.fire({
            title: 'Update Product?',
            icon: 'info',
            showCancelButton: true,
            confirmButtonColor: '#8E44AD',
            confirmButtonText: 'Yes, Update!'
        }).then((result) => { if (result.isConfirmed) document.getElementById('formEditProduct' + id).submit(); });
    }

    $(document).ready(function() {
        initializeProductTable();

        $(document).on('click', '.btn-delete', function() {
            let form = $(this).closest('form');
            Swal.fire({
                title: 'Delete Product?',
                text: "Permanently remove this from inventory?",
                icon: 'error',
                showCancelButton: true,
                confirmButtonColor: '#e84393',
                confirmButtonText: 'Yes, Delete it!'
            }).then((result) => { if (result.isConfirmed) form.submit(); });
        });

        @if(session('success'))
            Swal.fire({ icon: 'success', title: 'Success!', text: "{{ session('success') }}", timer: 2000, showConfirmButton: false });
        @endif
    });
</script>
@endsection