@extends('layouts.admin')
@section('title', 'Staff Management')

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
    #staffTable { border-collapse: collapse !important; border: 1px solid var(--cn-border) !important; width: 100% !important; }

    #staffTable thead th {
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

    /* ─── 5. MOBILE FIXES (PREMIUM 95px GRID LOGIC) ─── */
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

        /* Alignment Grid Fix */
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

    /* ─── 6. STAFF SPECIFIC BADGES ─── */
    .staff-badge { font-size: 10px; font-weight: 800; padding: 5px 12px; border-radius: 20px; display: inline-flex; align-items: center; gap: 6px; letter-spacing: 0.5px; }
    .badge-admin { background: rgba(232, 67, 147, 0.1); color: var(--c-accent); border: 1px solid rgba(232, 67, 147, 0.2); }
    .badge-staff { background: var(--cp-xlight); color: var(--cp); border: 1px solid var(--cp-light); }

    .border-left-brand  { border-left: 5px solid var(--cp) !important; }
    .border-left-green  { border-left: 5px solid #27ae60 !important; }
    .border-left-accent { border-left: 5px solid var(--c-accent) !important; }

    .btn-brand { background-color: var(--cp); color: white; border: none; }
    .btn-brand:hover { background-color: var(--cd); color: white; }

    /* ─── 7. MODALS & PASSWORDS ─── */
    .modal-content { border-radius: 12px !important; border: none !important; box-shadow: 0 20px 60px rgba(0,0,0,0.2) !important; }
    .modal-header { background: var(--cd) !important; color: #fff !important; }
    .pass-group { position: relative; }
    .toggle-password { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); background: none; border: none; color: var(--ct-muted); cursor: pointer; z-index: 10; }
</style>

<div class="container-fluid py-3 py-lg-4">
    
    <!-- HEADER -->
    <div class="ledger-header-area d-flex justify-content-between align-items-center">
        <div>
            <h4 class="ledger-title m-0"><i class="fas fa-user-tie me-3"></i> STAFF MEMBERS</h4>
            <p class="text-muted mb-0 small ps-0 ps-md-5">Manage salon professionals, roles and commissions</p>
        </div>
        <button class="btn btn-brand fw-bold px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addStaffModal">
            <i class="fas fa-plus-circle me-2"></i> REGISTER STAFF
        </button>
    </div>

    <!-- METRICS -->
    <div class="row g-3 g-lg-4 mb-3">
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-brand">
                <div><div class="stat-label">TOTAL USERS</div><div class="stat-value">{{ $staff->count() }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: var(--cp-xlight); color: var(--cp);"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="ledger-stat-card border-left-green">
                <div><div class="stat-label">AVG. COMMISSION</div><div class="stat-value text-success">{{ number_format($staff->avg('commission_percentage'), 1) }}%</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(39, 174, 96, 0.1); color: #27ae60;"><i class="fas fa-percentage"></i></div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="ledger-stat-card border-left-accent">
                <div><div class="stat-label">TOTAL BASE SALARY</div><div class="stat-value" style="color: var(--c-accent);">Rs. {{ number_format($staff->sum('base_salary'), 0) }}</div></div>
                <div class="stat-icon-bg d-none d-sm-flex" style="background: rgba(232, 67, 147, 0.1); color: var(--c-accent);"><i class="fas fa-money-bill-wave"></i></div>
            </div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-container shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover w-100" id="staffTable">
                <thead>
                    <tr>
                        <th class="text-center" width="60">Sr#</th>
                        <th>Staff Name</th>
                        <th>Email / Contact</th>
                        <th class="text-center">Commission</th>
                        <th class="text-end">Base Salary</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($staff as $s)
                    <tr>
                        <td class="text-center fw-bold text-muted"></td>
                        <td class="fw-bold text-dark">{{ $s->name }}</td>
                        <td class="text-muted small">{{ $s->email }}</td>
                        <td class="text-center fw-bold text-primary">{{ $s->commission_percentage }}%</td>
                        <td class="text-end fw-bold text-dark">Rs. {{ number_format($s->base_salary, 0) }}</td>
                        <td class="text-center">
                            <span class="staff-badge {{ $s->role == 'admin' ? 'badge-admin' : 'badge-staff' }}">
                                <i class="fas {{ $s->role == 'admin' ? 'fa-shield-alt' : 'fa-id-badge' }}"></i>
                                {{ strtoupper($s->role) }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-sm btn-outline-brand fw-bold" data-bs-toggle="modal" data-bs-target="#editS{{ $s->id }}">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <form action="{{ route('staff.destroy', $s->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger fw-bold btn-delete">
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

<!-- MODAL: REGISTER STAFF -->
<div class="modal fade" id="addStaffModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('staff.store') }}" method="POST" class="modal-content" id="formAddStaff">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-white"><i class="fas fa-user-plus me-2"></i> Register New Staff Member</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control form-control-lg" placeholder="Enter full name" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">System Role</label>
                    <select name="role" class="form-select form-select-lg" required>
                        <option value="staff" selected>Staff Member (Standard Access)</option>
                        <option value="admin">Administrator (Full Access)</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-lg" placeholder="email@example.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Login Password</label>
                    <div class="pass-group">
                        <input type="password" name="password" class="form-control form-control-lg staff-pass-input" required>
                        <button type="button" class="toggle-password"><i class="fas fa-eye"></i></button>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label">Commission (%)</label>
                        <input type="number" name="commission_percentage" class="form-control form-control-lg" value="0" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Base Salary (Rs.)</label>
                        <input type="number" name="base_salary" class="form-control form-control-lg" value="0" required>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">REGISTER MEMBER</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: EDIT STAFF -->
@foreach($staff as $s)
<div class="modal fade" id="editS{{ $s->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('staff.update', $s->id) }}" method="POST" class="modal-content edit-staff-form">
            @csrf @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold text-white"><i class="fas fa-edit me-2"></i> Update Staff Record</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name" class="form-control form-control-lg" value="{{ $s->name }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">System Role</label>
                    <select name="role" class="form-select form-select-lg" required>
                        <option value="staff" {{ $s->role == 'staff' ? 'selected' : '' }}>Staff Member</option>
                        <option value="admin" {{ $s->role == 'admin' ? 'selected' : '' }}>Administrator</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-lg" value="{{ $s->email }}" required>
                </div>
                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label">Commission (%)</label>
                        <input type="number" name="commission_percentage" class="form-control form-control-lg" value="{{ $s->commission_percentage }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label">Base Salary (Rs.)</label>
                        <input type="number" name="base_salary" class="form-control form-control-lg" value="{{ $s->base_salary }}" required>
                    </div>
                </div>
                <div class="mt-3">
                    <label class="form-label">Change Password (Optional)</label>
                    <div class="pass-group">
                        <input type="password" name="password" class="form-control form-control-lg staff-pass-input" placeholder="Leave blank to keep same">
                        <button type="button" class="toggle-password"><i class="fas fa-eye"></i></button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-brand btn-lg w-100 fw-bold shadow-sm">SAVE CHANGES</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<script>
    function initializeStaffTable() {
        if ($.fn.DataTable.isDataTable('#staffTable')) { $('#staffTable').DataTable().destroy(); }
        var t = $('#staffTable').DataTable({
            "order": [[ 1, "asc" ]], 
            "pageLength": 10,
            "lengthMenu": [[10, 25, 50, 100], [10, 25, 50, 100]],
            "dom": "<'row mb-0'<'col-sm-6'l><'col-sm-6 text-end'f>>rt<'row mt-3'<'col-sm-5'i><'col-sm-7 text-end'p>>",
            "language": { 
                "search": "Filter Staff:",
                "lengthMenu": "Show _MENU_",
                "searchPlaceholder": "Search staff..."
            }
        });

        // Row numbering logic
        t.on('draw.dt', function () {
            var info = t.page.info();
            t.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = i + 1 + info.start;
            });
        });
        t.draw();
    }

    $(document).ready(function() {
        initializeStaffTable();

        // Password Toggle
        $(document).on('click', '.toggle-password', function() {
            const input = $(this).siblings('.staff-pass-input');
            const icon = $(this).find('i');
            if (input.attr('type') === 'password') {
                input.attr('type', 'text');
                icon.removeClass('fa-eye').addClass('fa-eye-slash');
            } else {
                input.attr('type', 'password');
                icon.removeClass('fa-eye-slash').addClass('fa-eye');
            }
        });

        // Delete Confirmation
        $(document).on('click', '.btn-delete', function() {
            let form = $(this).closest('form');
            Swal.fire({
                title: 'Remove Staff?',
                text: "Permanently remove this record and all permissions?",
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