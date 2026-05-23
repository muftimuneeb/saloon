@extends('layouts.admin')
@section('title', 'Smart Billing Engine')

@section('content')
<style>
    /* ─── BILLING CARD ─── */
    .billing-card {
        background: var(--cn-card);
        border-radius: 12px;
        border: 1px solid var(--cn-border);
        box-shadow: 0 4px 15px var(--cp-glow2);
        overflow: hidden;
        height: 100%;
        margin-bottom: 1rem;
    }

    /* ─── HEADER BAR ─── */
    .billing-header {
        background: var(--cd);
        color: var(--cd-text-on);
        padding: 12px 20px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-size: 13px;
        border-bottom: 1px solid var(--cd-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
    }

    /* ─── SUMMARY BOX ─── */
    .summary-box {
        background: var(--cp-xxlight);
        border: 1px solid var(--cn-border);
        border-radius: 10px;
        padding: 20px;
    }
    .grand-total-label {
        font-size: 11px;
        text-transform: uppercase;
        color: var(--ct-muted);
        font-weight: 800;
        letter-spacing: 1px;
    }
    .grand-total-value {
        font-size: clamp(22px, 4vw, 32px); 
        font-weight: 800;
        color: var(--cp);
        line-height: 1.2;
        margin: 8px 0;
        /* FIX: ONE LINER */
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        display: block;
    }

    /* ─── INPUTS ─── */
    .form-control-billing {
        border: 1px solid var(--cn-border);
        border-radius: 6px;
        padding: 8px 12px;
        font-size: 14px;
        transition: all 0.2s;
        width: 100%;
        background: #fff;
        color: var(--ct-body);
    }
    .form-control-billing:focus {
        border-color: var(--cp);
        box-shadow: 0 0 0 3px var(--cp-glow);
        outline: none;
    }

    /* FIX: SMALL BOXES FOR PRICE AND QTY */
    .price-input { max-width: 100px !important; text-align: right; }
    .qty-input   { max-width: 70px !important; text-align: center; }

    /* ─── PHONE FIELD STATES ─── */
    .phone-checking { border-color: #f0ad4e !important; }
    .phone-exists   { border-color: #e84393 !important; box-shadow: 0 0 0 3px rgba(232,67,147,0.2) !important; }
    .phone-ok       { border-color: #28a745 !important; box-shadow: 0 0 0 3px rgba(40,167,69,0.15) !important; }

    /* ─── PAID AMOUNT INPUT ─── */
    .paid-input-field {
        background: #fff;
        border: 1.5px solid var(--cn-border);
        border-radius: 8px;
        color: var(--ct-heading);
        font-size: 18px;
        font-weight: 700;
        padding: 10px 14px;
        width: 100%;
    }

    /* ─── BALANCE ROW ─── */
    .balance-row {
        background: var(--cp-xlight);
        border: 1px solid var(--cn-border);
        border-radius: 8px;
        padding: 10px 14px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 12px;
    }
    .balance-label { font-size: 13px; font-weight: 700; color: var(--cp-dark); }
    .balance-value { font-size: 15px; font-weight: 800; color: var(--cp); }

    /* ─── BUTTONS ─── */
    .btn-add-line {
        border: 2px dashed var(--cn-border);
        color: var(--ct-muted);
        font-weight: 700;
        width: 100%;
        padding: 10px;
        border-radius: 8px;
        background: #fff;
        margin-top: 10px;
    }
    .btn-finalize {
        background: var(--c-accent);
        color: #fff;
        font-weight: 800;
        border: none;
        border-radius: 10px;
        padding: 16px;
        width: 100%;
        font-size: 15px;
        margin-top: 16px;
        box-shadow: 0 4px 14px rgba(232, 67, 147, 0.30);
    }

    .remove-row {
        color: var(--c-accent);
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px; height: 30px;
        border-radius: 50%;
    }

    /* ─── TABLE ─── */
    .table-responsive { border: none; }
    #services_table th {
        font-size: 11px;
        color: var(--ct-muted);
        text-transform: uppercase;
        padding: 10px;
    }
    #services_table td { vertical-align: middle; padding: 8px; }

    /* ─── RESPONSIVE TWEAKS ─── */
    @media (max-width: 768px) {
        .container-fluid { padding: 10px; }
        .billing-header { flex-direction: column; text-align: center; }
        #package_select { width: 100% !important; }
        .grand-total-value { font-size: 24px; }
        .price-input, .qty-input { max-width: 80px !important; }
    }
</style>

<div class="container-fluid py-3 py-lg-4" id="billing_root">

    <!-- Page Header (Updated with System Time) -->
    <div class="row align-items-center mb-4 g-3">
        <div class="col-12 col-md-7">
            <h4 class="m-0 fw-800" style="color: var(--ct-heading);">
                <i class="fas fa-file-invoice me-2" style="color: var(--cp);"></i> SMART BILLING ENGINE
            </h4>
        </div>
        <div class="col-12 col-md-5 text-md-end">
            <span class="badge p-2 fw-bold" style="background: var(--cp-xlight); color: var(--cp); border: 1px solid var(--cn-border);">
                <i class="far fa-calendar-alt me-1"></i> {{ date('d M, Y') }} | <i class="far fa-clock me-1"></i> {{ date('h:i A') }}
            </span>
        </div>
    </div>

    <form action="{{ route('bills.store') }}" method="POST" id="billingForm">
        @csrf
        <input type="hidden" name="staff_id" value="{{ auth()->id() }}">

        <div class="row g-3 g-lg-4">

            <!-- ── LEFT: Invoice Items ── -->
            <div class="col-lg-8 col-xl-9">
                <div class="billing-card">
                    <div class="billing-header">
                        <span><i class="fas fa-receipt me-2" style="color: var(--c-secondary);"></i> Service Selection</span>
                        <select id="package_select" class="form-select form-select-sm" style="min-width: 240px; cursor: pointer;">
                            <option value="">⚡ Add Multiple Packages</option>
                            @foreach($packages as $pkg)
                                <option value="{{ $pkg->id }}" data-price="{{ (int)$pkg->package_price }}" data-name="{{ $pkg->name }}">
                                    {{ $pkg->name }} (Rs. {{ number_format($pkg->package_price, 0) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="p-3 p-lg-4">

                        <!-- Client Info Section -->
                        <div class="customer-toggle" style="background: var(--cp-xxlight); border: 1px solid var(--cn-border); border-radius: 8px; padding: 15px; margin-bottom: 20px;">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="fw-bold m-0 small"><i class="fas fa-user-circle me-1"></i> Client Information</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" id="is_new_customer" name="customer_type" value="new">
                                    <label class="form-check-label small fw-bold" for="is_new_customer">New Customer?</label>
                                </div>
                            </div>

                            <div id="existing_customer_div">
                                <select name="customer_id" id="customer_id_select" class="form-select form-control-billing">
                                    <option value="">Select Existing Client</option>
                                    @foreach($customers as $c)
                                        <option value="{{ $c->id }}">{{ $c->name }} ({{ $c->phone }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div id="new_customer_div" style="display:none;">
                                <div class="row g-2">
                                    <div class="col-6">
                                        <input type="text" id="new_customer_name" name="new_customer_name" class="form-control form-control-billing" placeholder="Client Name">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" id="new_customer_phone" name="new_customer_phone" class="form-control form-control-billing" placeholder="Phone" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
                                        <div id="phone_status_hint"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label class="small fw-bold text-uppercase mb-1 d-block">Payment Mode</label>
                                <select name="payment_method" class="form-select form-control-billing">
                                    <option value="Cash">Cash</option>
                                    <option value="Online">Online</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="small fw-bold text-uppercase mb-1 d-block">Billed By</label>
                                <input type="text" class="form-control form-control-billing" value="{{ auth()->user()->name }}" disabled>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table no-datatable" id="services_table">
                                <thead>
                                    <tr>
                                        <th>Service / Product</th>
                                        <th width="120">Price</th>
                                        <th width="90">Qty</th>
                                        <th class="text-end">Total</th>
                                        <th width="40"></th>
                                    </tr>
                                </thead>
                                <tbody id="bill_tbody">
                                    <tr class="service-row">
                                        <td>
                                            <select name="items[0][service_id]" class="form-select form-control-billing service-dropdown">
                                                <option value="">Choose Service</option>
                                                @foreach($services as $s)
                                                    <option value="{{ $s->id }}" data-price="{{ (int)$s->price }}">{{ $s->name }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="number" name="items[0][price]" class="form-control form-control-billing price-input" value="0"></td>
                                        <td><input type="number" name="items[0][qty]" class="form-control form-control-billing qty-input" value="1" min="1"></td>
                                        <td class="text-end fw-bold">Rs. <span class="row-total">0</span></td>
                                        <td><span class="remove-row"><i class="fas fa-times-circle text-danger"></i></span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <button type="button" class="btn-add-line" id="add_row_btn"><i class="fas fa-plus-circle me-1"></i> ADD ANOTHER LINE</button>
                    </div>
                </div>
            </div>

            <!-- ── RIGHT: Summary ── -->
            <div class="col-lg-4 col-xl-3">
                <div class="billing-card p-3 p-lg-4">
                    <h6 class="fw-bold mb-3 small text-uppercase"><i class="fas fa-calculator me-1"></i> Summary</h6>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="small text-muted">Sub-Total</span>
                        <span class="fw-bold">Rs. <span id="subtotal_display">0</span></span>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-7">
                            <select id="discount_type" name="discount_type" class="form-select form-select-sm">
                                <option value="none">No Discount</option>
                                <option value="flat">Rs.</option>
                                <option value="percent">%</option>
                            </select>
                        </div>
                        <div class="col-5">
                            <input type="number" name="discount_value" id="discount_value" class="form-control form-control-sm" value="0">
                        </div>
                    </div>

                    <div class="summary-box">
                        <div class="grand-total-label">Total Payable</div>
                        <div class="grand-total-value">Rs. <span id="grand_total_display">0</span></div>
                        <input type="hidden" name="grand_total" id="grand_total_hidden" value="0">

                        <hr class="my-3">

                        <label class="small fw-bold text-uppercase mb-1">Amount Received</label>
                        <input type="number" name="paid_amount" id="paid_amount" class="paid-input-field" placeholder="0">
                        
                        <div class="balance-row">
                            <span class="balance-label">Balance Due</span>
                            <span class="balance-value">Rs. <span id="due_display">0</span></span>
                        </div>
                    </div>

                    <button type="submit" class="btn-finalize"><i class="fas fa-print"></i> FINALIZE & PRINT</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
(function () {
    // 1. Alert Logic
    @if(session('error_msg'))
        setTimeout(function() { Swal.fire({ icon: 'error', title: 'Error', text: "{{ session('error_msg') }}", confirmButtonColor: '#e84393' }); }, 100);
    @endif

    var CSRF_TOKEN = '{{ csrf_token() }}';
    var CHECK_PHONE_URL = '{{ route("bills.checkPhone") }}';

    function initBillingEngine() {
        var root = document.getElementById('billing_root');
        if (!root || root.getAttribute('data-billing-ready') === '1') return;
        root.setAttribute('data-billing-ready', '1');

        var servicesData = @json($services);
        var rowIndex = 1;
        var phoneCheckTimer = null;
        var phoneIsBlocked = false;

        function buildServiceOptions() {
            var html = '<option value="">Choose Service</option>';
            servicesData.forEach(s => { html += '<option value="'+s.id+'" data-price="'+parseInt(s.price)+'">'+s.name+'</option>'; });
            return html;
        }

        // 2. Phone Check logic
        var phoneInput = document.getElementById('new_customer_phone');
        var phoneHint = document.getElementById('phone_status_hint');

        function checkPhoneDuplicate(phone) {
            if (!phone || phone.length < 7) { 
                phoneInput.classList.remove('phone-checking', 'phone-exists', 'phone-ok'); 
                phoneHint.textContent = ''; return; 
            }
            phoneInput.classList.add('phone-checking');
            fetch(CHECK_PHONE_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN },
                body: JSON.stringify({ phone: phone })
            })
            .then(res => res.json())
            .then(data => {
                phoneInput.classList.remove('phone-checking');
                if (data.exists) {
                    phoneIsBlocked = true;
                    phoneInput.classList.add('phone-exists');
                    phoneHint.textContent = '⚠️ Registered: ' + data.customer_name;
                    phoneHint.style.color = '#e84393';
                } else {
                    phoneIsBlocked = false;
                    phoneInput.classList.add('phone-ok');
                    phoneHint.textContent = '✅ Available';
                    phoneHint.style.color = '#28a745';
                }
            });
        }

        if (phoneInput) {
            phoneInput.addEventListener('input', function() {
                clearTimeout(phoneCheckTimer);
                if (this.value.length >= 7) phoneCheckTimer = setTimeout(() => checkPhoneDuplicate(this.value), 700);
            });
        }

        // 3. Calculation logic (UPDATED TO PREVENT OVERPAYMENT)
        function calculateAll() {
            var subtotal = 0;
            document.querySelectorAll('#bill_tbody .service-row').forEach(row => {
                var p = parseFloat(row.querySelector('.price-input').value) || 0;
                var qtyEl = row.querySelector('.qty-input');
                var q = parseFloat(qtyEl.value);
                if (q < 1 && qtyEl.value !== '') { qtyEl.value = 1; q = 1; }
                var t = p * q;
                row.querySelector('.row-total').innerText = Math.round(t).toLocaleString();
                subtotal += t;
            });

            document.getElementById('subtotal_display').innerText = Math.round(subtotal).toLocaleString();
            var discType = document.getElementById('discount_type').value;
            var discVal = parseFloat(document.getElementById('discount_value').value) || 0;
            var discAmt = discType === 'flat' ? discVal : (discType === 'percent' ? subtotal * discVal / 100 : 0);
            
            var grand = Math.max(0, subtotal - discAmt);
            var paidInput = document.getElementById('paid_amount');
            var paid = parseFloat(paidInput.value) || 0;

            // FIX: If user tries to enter more than grand total, reset it to grand total
            if (paid > grand) {
                paid = grand;
                paidInput.value = Math.round(grand);
            }

            document.getElementById('grand_total_display').innerText = Math.round(grand).toLocaleString();
            document.getElementById('grand_total_hidden').value = Math.round(grand);
            
            // FIX: Balance due should be (Grand Total - Paid Amount)
            var balanceDue = grand - paid;
            document.getElementById('due_display').innerText = Math.round(balanceDue).toLocaleString();
        }

        // 4. Dynamic Rows
        document.getElementById('add_row_btn').addEventListener('click', function () {
            var tbody = document.getElementById('bill_tbody');
            var tr = document.createElement('tr');
            tr.classList.add('service-row');
            tr.innerHTML = '<td><select name="items['+rowIndex+'][service_id]" class="form-select form-control-billing service-dropdown">'+buildServiceOptions()+'</select></td><td><input type="number" name="items['+rowIndex+'][price]" class="form-control form-control-billing price-input" value="0"></td><td><input type="number" name="items['+rowIndex+'][qty]" class="form-control form-control-billing qty-input" value="1" min="1"></td><td class="text-end fw-bold">Rs. <span class="row-total">0</span></td><td><span class="remove-row"><i class="fas fa-times-circle text-danger"></i></span></td>';
            tbody.appendChild(tr);
            rowIndex++;
        });

        // 5. Package integration
        document.getElementById('package_select').addEventListener('change', function() {
            var opt = this.options[this.selectedIndex]; if (!opt.value) return;
            var tr = document.createElement('tr'); tr.classList.add('service-row');
            tr.innerHTML = '<td><div class="d-flex align-items-center gap-2"><input type="text" class="form-control form-control-billing fw-bold" style="color:var(--cp);" value="'+opt.dataset.name+'" readonly><span class="badge bg-light text-primary border">PKG</span></div><input type="hidden" name="items['+rowIndex+'][service_id]" value=""><input type="hidden" name="items['+rowIndex+'][name]" value="'+opt.dataset.name+'"></td><td><input type="number" name="items['+rowIndex+'][price]" class="form-control form-control-billing price-input" value="'+opt.dataset.price+'"></td><td><input type="number" name="items['+rowIndex+'][qty]" class="form-control form-control-billing qty-input" value="1" min="1"></td><td class="text-end fw-bold">Rs. <span class="row-total">'+opt.dataset.price+'</span></td><td><span class="remove-row"><i class="fas fa-times-circle text-danger"></i></span></td>';
            document.getElementById('bill_tbody').insertBefore(tr, document.getElementById('bill_tbody').firstChild);
            rowIndex++; this.value = ''; calculateAll();
        });

        // 6. Toggles & Listeners
        document.getElementById('is_new_customer').addEventListener('change', function() {
            document.getElementById('new_customer_div').style.display = this.checked ? 'block' : 'none';
            document.getElementById('existing_customer_div').style.display = this.checked ? 'none' : 'block';
        });

        root.addEventListener('input', calculateAll);
        root.addEventListener('change', e => {
            if (e.target.classList.contains('service-dropdown')) {
                var sel = e.target; sel.closest('tr').querySelector('.price-input').value = sel.options[sel.selectedIndex].dataset.price || 0;
                calculateAll();
            }
        });
        root.addEventListener('click', e => { if (e.target.closest('.remove-row')) { e.target.closest('tr').remove(); calculateAll(); } });

        document.getElementById('billingForm').addEventListener('submit', function(e) {
            var ok = true;
            if (document.getElementById('is_new_customer').checked) {
                if (!document.getElementById('new_customer_name').value || !document.getElementById('new_customer_phone').value) ok = false;
                if (ok && phoneIsBlocked) { e.preventDefault(); Swal.fire({ icon: 'warning', title: 'Blocked', text: 'This phone is already registered.' }); return; }
            } else if (!document.getElementById('customer_id_select').value) ok = false;
            if (!ok) { e.preventDefault(); Swal.fire({ icon: 'warning', title: 'Missing Info', text: 'Check Name and Phone' }); }
        });
    }

    function resetAndInit() { var root = document.getElementById('billing_root'); if (root) { root.removeAttribute('data-billing-ready'); initBillingEngine(); } }
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', resetAndInit); else resetAndInit();
    document.addEventListener('turbo:load', resetAndInit);
    document.addEventListener('pjax:success', resetAndInit);
})();
</script>
@endsection