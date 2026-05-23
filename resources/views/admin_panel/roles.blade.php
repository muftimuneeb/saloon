@extends('layouts.admin')
@section('title', 'Staff Access Control')

@section('content')
<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    :root {
        --brand:        #8E44AD;
        --brand-light:  rgba(142,68,173,0.10);
        --brand-border: rgba(142,68,173,0.22);
        --green:        #27ae60;
        --red:          #e53e3e;
        --border:       #e2e8f0;
        --muted:        #8a94a6;
        --text:         #2C2C2C;
        --bg:           #F8F5FB;
        --white:        #ffffff;
        --shadow:       0 4px 24px rgba(142,68,173,0.09);
    }

    .rp-wrap { padding: 4px 0; }

    /* Header */
    .rp-header { margin-bottom: 24px; }
    .rp-header h2 {
        font-size: 20px; font-weight: 800; color: var(--text);
        margin: 0 0 4px; display: flex; align-items: center; gap: 10px;
    }
    .rp-header h2 .rp-badge {
        font-size: 10px; font-weight: 700; letter-spacing: .6px;
        background: var(--brand-light); color: var(--brand);
        padding: 3px 10px; border-radius: 20px; border: 1px solid var(--brand-border);
        text-transform: uppercase;
    }
    .rp-header p { color: var(--muted); font-size: 13px; margin: 0; }

    /* Selector */
    .rp-selector {
        background: var(--white); border: 1px solid var(--border);
        border-radius: 14px; padding: 20px 24px; margin-bottom: 22px;
        box-shadow: var(--shadow); display: flex; align-items: flex-end; gap: 20px; flex-wrap: wrap;
    }
    .rp-selector .sel-group { flex: 0 0 360px; }
    .rp-selector label {
        display: block; font-size: 10.5px; font-weight: 800;
        text-transform: uppercase; letter-spacing: 1px; color: var(--muted); margin-bottom: 7px;
    }
    .rp-selector select {
        width: 100%; padding: 10px 36px 10px 14px;
        border: 2px solid var(--border); border-radius: 10px;
        font-size: 13.5px; font-weight: 600; color: var(--text);
        background: var(--white) url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%238E44AD' d='M6 8L1 3h10z'/%3E%3C/svg%3E") no-repeat right 13px center;
        appearance: none; outline: none; cursor: pointer; transition: border-color .2s;
    }
    .rp-selector select:focus { border-color: var(--brand); }
    .rp-selector .sel-info {
        flex: 1; background: #fffbf0; border: 1px solid #fde68a;
        border-left: 4px solid #f6ad55; border-radius: 10px;
        padding: 11px 15px; font-size: 12px; color: #7d4a00; font-weight: 500; min-width: 220px;
    }

    /* Empty state */
    .rp-empty {
        background: var(--white); border: 2px dashed var(--border);
        border-radius: 16px; padding: 60px 24px; text-align: center; color: var(--muted);
    }
    .rp-empty i { font-size: 44px; opacity: .25; color: var(--brand); margin-bottom: 14px; display: block; }
    .rp-empty p { font-size: 14px; font-weight: 600; margin: 0 0 4px; }
    .rp-empty small { font-size: 12.5px; }

    /* Permission card */
    .rp-card {
        background: var(--white); border: 1px solid var(--border);
        border-radius: 16px; overflow: hidden; box-shadow: var(--shadow); display: none;
    }
    .rp-card.active { display: block; animation: rpIn .3s cubic-bezier(.16,1,.3,1); }
    @keyframes rpIn { from { opacity:0; transform:translateY(14px); } to { opacity:1; transform:translateY(0); } }

    /* Card head */
    .rp-card-head {
        padding: 18px 24px; border-bottom: 1px solid var(--border);
        background: linear-gradient(135deg,rgba(142,68,173,.05) 0%,#fff 100%);
        display: flex; justify-content: space-between; align-items: center;
    }
    .rp-card-head h5 { font-size: 15px; font-weight: 800; margin: 0 0 4px; color: var(--text); }
    .rp-card-head h5 span { color: var(--brand); }
    .rp-card-head .sid {
        font-size: 10.5px; font-weight: 700; color: var(--brand);
        background: var(--brand-light); padding: 3px 10px;
        border-radius: 20px; border: 1px solid var(--brand-border);
    }
    .rp-card-head .hd-icon {
        width: 44px; height: 44px; border-radius: 50%;
        background: var(--brand-light); display: flex; align-items: center; justify-content: center;
    }
    .rp-card-head .hd-icon i { color: var(--brand); font-size: 17px; }

    /* Bulk bar */
    .rp-bulk {
        padding: 10px 24px; background: #fafbfd; border-bottom: 1px solid var(--border);
        display: flex; align-items: center; gap: 8px; flex-wrap: wrap;
    }
    .rp-bulk span { font-size: 11px; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: .5px; margin-right: 2px; }
    .bulk-btn {
        padding: 5px 13px; border-radius: 6px; border: 1.5px solid var(--border);
        font-size: 11.5px; font-weight: 700; cursor: pointer; background: var(--white);
        color: var(--text); transition: all .15s; font-family: inherit;
    }
    .bulk-btn:hover { border-color: var(--brand); color: var(--brand); background: var(--brand-light); }
    .bulk-btn.grant { border-color: var(--green); color: var(--green); }
    .bulk-btn.grant:hover { background: #f0fff4; }
    .bulk-btn.revoke { border-color: var(--red); color: var(--red); }
    .bulk-btn.revoke:hover { background: #fff5f5; }

    /* Accordion */
    .rp-modules { padding: 8px 0; }
    .mod-item { border-bottom: 1px solid var(--border); }
    .mod-item:last-child { border-bottom: none; }

    /* FIX: Accordion trigger no longer contains the checkbox directly.
       The checkbox sits BEFORE the trigger area to avoid conflict. */
    .mod-header {
        display: flex; align-items: center;
        padding: 14px 24px; background: var(--white); transition: background .15s;
    }
    .mod-header:hover { background: #faf8ff; }
    .mod-header.open { background: rgba(142,68,173,.04); }

    .mod-all-toggle {
        appearance: none; -webkit-appearance: none;
        width: 36px; height: 20px; border-radius: 10px;
        background: #cbd5e0; cursor: pointer; position: relative;
        transition: background .2s; margin-right: 14px; flex-shrink: 0;
    }
    .mod-all-toggle::after {
        content: ''; position: absolute; top: 2px; left: 2px;
        width: 16px; height: 16px; border-radius: 50%;
        background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.2); transition: left .2s;
    }
    .mod-all-toggle:checked { background: var(--brand); }
    .mod-all-toggle:checked::after { left: 18px; }

    /* Clickable area for accordion (everything after the checkbox) */
    .mod-trigger-area {
        display: flex; align-items: center; flex: 1; cursor: pointer; user-select: none;
    }
    .mod-icon {
        width: 34px; height: 34px; border-radius: 9px;
        background: var(--brand-light); border: 1px solid var(--brand-border);
        display: flex; align-items: center; justify-content: center;
        margin-right: 13px; flex-shrink: 0;
    }
    .mod-icon i { color: var(--brand); font-size: 13px; }
    .mod-label { font-size: 13.5px; font-weight: 800; color: var(--text); flex: 1; }
    .mod-count {
        font-size: 10.5px; font-weight: 700; color: var(--brand);
        background: var(--brand-light); padding: 2px 9px;
        border-radius: 20px; margin-right: 12px; border: 1px solid var(--brand-border);
    }
    .mod-chevron { font-size: 9px; color: var(--muted); transition: transform .22s; flex-shrink: 0; }
    .mod-header.open .mod-chevron { transform: rotate(90deg); color: var(--brand); }

    /* Sub rows */
    .mod-subs {
        display: none; background: #faf9ff;
        border-top: 1px solid var(--border); padding: 6px 0;
    }
    .mod-subs.open { display: block; animation: subIn .2s ease; }
    @keyframes subIn { from { opacity:0; } to { opacity:1; } }

    .sub-row {
        display: flex; align-items: center;
        padding: 10px 24px 10px 76px;
        border-bottom: 1px solid #f0f0f6; transition: background .12s;
    }
    .sub-row:last-child { border-bottom: none; }
    .sub-row:hover { background: rgba(142,68,173,.04); }

    .sub-dot { width: 6px; height: 6px; border-radius: 50%; background: rgba(142,68,173,.4); margin-right: 12px; flex-shrink: 0; }
    .sub-name { font-size: 13px; font-weight: 600; color: #4a5568; flex: 1; }

    .sub-toggle {
        appearance: none; -webkit-appearance: none;
        width: 44px; height: 24px; border-radius: 12px;
        background: #cbd5e0; cursor: pointer; position: relative;
        transition: background .2s; flex-shrink: 0;
    }
    .sub-toggle::after {
        content: ''; position: absolute; top: 3px; left: 3px;
        width: 18px; height: 18px; border-radius: 50%;
        background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,.2); transition: left .2s;
    }
    .sub-toggle:checked { background: var(--brand); }
    .sub-toggle:checked::after { left: 23px; }

    .sub-status { font-size: 11px; font-weight: 700; margin-left: 10px; width: 40px; color: var(--muted); }
    .sub-toggle:checked ~ .sub-status { color: var(--brand); }

    /* Footer */
    .rp-footer {
        padding: 16px 24px; background: #fafbfd; border-top: 1px solid var(--border);
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 10px;
    }
    .rp-footer .foot-note { font-size: 12px; color: var(--muted); font-weight: 500; }
    .rp-footer .foot-note i { margin-right: 5px; color: var(--brand); }

    .btn-save-perm {
        background: var(--brand); color: #fff; border: none;
        padding: 11px 28px; border-radius: 10px; font-weight: 700;
        font-size: 13.5px; cursor: pointer; font-family: inherit;
        box-shadow: 0 4px 14px rgba(142,68,173,.35); transition: all .2s;
        display: flex; align-items: center; gap: 8px;
    }
    .btn-save-perm:hover { background: #71368A; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(142,68,173,.45); }
    .btn-save-perm:active { transform: translateY(0); }
</style>

<div class="rp-wrap">

    {{-- Page Header --}}
    <div class="rp-header">
        <h2>
            <i class="fas fa-shield-alt" style="color:var(--brand);"></i>
            Staff Access Control
            <span class="rp-badge">Role Permissions</span>
        </h2>
        <p>Select a staff member, then toggle which menus they can access.</p>
    </div>

    {{-- Staff Selector --}}
    <div class="rp-selector">
        <div class="sel-group">
            <label><i class="fas fa-user me-1"></i> Select Staff Member</label>
            <select id="staffSelector">
                <option value="" disabled selected>— Choose a staff member —</option>
                @foreach($staffMembers as $member)
                    <option value="rp-{{ $member->id }}">{{ $member->name }} ({{ $member->email }})</option>
                @endforeach
            </select>
        </div>
        <div class="sel-info">
            <i class="fas fa-lock me-1"></i>
            <strong>Note:</strong> Admin accounts have unrestricted access and are not listed here.
        </div>
    </div>

    {{-- Empty State --}}
    <div id="rpEmpty" class="rp-empty">
        <i class="fas fa-user-shield"></i>
        <p>No staff member selected</p>
        <small>Select a staff member above to manage their permissions.</small>
    </div>

    {{-- ══════════════════════════════════════════════════════
         One permission card per staff member.
         FIX: All permission checks use $member->permissions collection
              (already eager-loaded in controller) — ZERO extra DB queries.
    ══════════════════════════════════════════════════════ --}}

    @foreach($staffMembers as $member)

    {{-- Pre-compute a keyed collection once per member (no extra queries) --}}
    @php
        $permsKeyed = $member->permissions->keyBy('module');
    @endphp

    <div class="rp-card" id="rp-{{ $member->id }}">

        <div class="rp-card-head">
            <div>
                <h5>Permissions for: <span>{{ $member->name }}</span></h5>
                <span class="sid"><i class="fas fa-id-badge me-1"></i>Staff ID #{{ $member->id }}</span>
            </div>
            <div class="hd-icon"><i class="fas fa-user-lock"></i></div>
        </div>

        <div class="rp-bulk">
            <span>Quick:</span>
            <button type="button" class="bulk-btn grant" onclick="bulkAll('rp-{{ $member->id }}', true)">
                <i class="fas fa-check-double me-1"></i>Grant All
            </button>
            <button type="button" class="bulk-btn revoke" onclick="bulkAll('rp-{{ $member->id }}', false)">
                <i class="fas fa-ban me-1"></i>Revoke All
            </button>
        </div>

        <form action="{{ route('roles.update', $member->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="rp-modules">

                @foreach($menuStructure as $moduleKey => $moduleData)
                @php
                    $subKeys      = array_keys($moduleData['subs']);
                    $subCount     = count($subKeys);

                    // FIX: Use the keyed collection — no DB queries here
                    $enabledCount = collect($subKeys)
                        ->filter(fn($k) => isset($permsKeyed[$k]) && $permsKeyed[$k]->can_access)
                        ->count();

                    $allEnabled = ($enabledCount === $subCount && $subCount > 0);
                @endphp

                <div class="mod-item">
                    {{-- FIX: Checkbox and accordion trigger are now SEPARATE elements.
                         Checkbox handles its own click. Trigger area handles accordion. --}}
                    <div class="mod-header" id="modHeader_{{ $member->id }}_{{ $moduleKey }}">

                        {{-- Master module toggle (checkbox only — no accordion conflict) --}}
                        <input type="checkbox"
                               class="mod-all-toggle"
                               id="modAll_{{ $member->id }}_{{ $moduleKey }}"
                               {{ $allEnabled ? 'checked' : '' }}
                               onchange="toggleModuleAll(this, '{{ $member->id }}', '{{ $moduleKey }}')"
                               title="Enable / disable all in this module">

                        {{-- Accordion trigger area (everything to the right of checkbox) --}}
                        <div class="mod-trigger-area" onclick="toggleModule('{{ $member->id }}', '{{ $moduleKey }}')">
                            <div class="mod-icon">
                                <i class="fas {{ $moduleData['icon'] }}"></i>
                            </div>
                            <span class="mod-label">{{ $moduleData['label'] }}</span>
                            <span class="mod-count">{{ $subCount }} {{ Str::plural('item', $subCount) }}</span>
                            <i class="fas fa-chevron-right mod-chevron"></i>
                        </div>
                    </div>

                    <div class="mod-subs" id="modSubs_{{ $member->id }}_{{ $moduleKey }}">
                        @foreach($moduleData['subs'] as $subKey => $subLabel)
                        @php
                            // FIX: Read from keyed collection — no DB query
                            $isOn = isset($permsKeyed[$subKey]) && $permsKeyed[$subKey]->can_access;
                        @endphp
                        <div class="sub-row">
                            <div class="sub-dot"></div>
                            <span class="sub-name">{{ $subLabel }}</span>
                            <input type="checkbox"
                                   class="sub-toggle sub-{{ $member->id }}-{{ $moduleKey }}"
                                   name="permissions[]"
                                   value="{{ $subKey }}"
                                   {{ $isOn ? 'checked' : '' }}
                                   id="sub_{{ $member->id }}_{{ $subKey }}"
                                   onchange="updateSubStatus(this, '{{ $member->id }}', '{{ $moduleKey }}')">
                            <span class="sub-status">{{ $isOn ? 'ON' : 'OFF' }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                @endforeach
            </div>

            <div class="rp-footer">
                <div class="foot-note">
                    <i class="fas fa-info-circle"></i>
                    Changes apply after saving.
                </div>
                <button type="submit" class="btn-save-perm">
                    <i class="fas fa-save"></i>
                    Save Permissions for {{ $member->name }}
                </button>
            </div>
        </form>

    </div>
    @endforeach

</div>

<script>
/* ── Staff selector ─────────────────────────────────────── */
document.getElementById('staffSelector').addEventListener('change', function () {
    document.querySelectorAll('.rp-card').forEach(el => el.classList.remove('active'));
    document.getElementById('rpEmpty').style.display = 'none';
    const card = document.getElementById(this.value);
    if (card) card.classList.add('active');
    else document.getElementById('rpEmpty').style.display = 'block';
});

/* ── Accordion toggle ────────────────────────────────────
   FIX: Now uses IDs directly — no reliance on DOM siblings.
   Clicking the mod-trigger-area toggles only the accordion.
   Clicking the mod-all-toggle checkbox handles only permissions.
────────────────────────────────────────────────────────── */
function toggleModule(memberId, moduleKey) {
    const header = document.getElementById(`modHeader_${memberId}_${moduleKey}`);
    const subs   = document.getElementById(`modSubs_${memberId}_${moduleKey}`);

    const isOpen = header.classList.contains('open');

    // Close all other open modules in the same card
    const cardId = `rp-${memberId}`;
    document.querySelectorAll(`#${cardId} .mod-header.open`).forEach(h => {
        if (h !== header) {
            h.classList.remove('open');
            const key = h.id.replace(`modHeader_${memberId}_`, '');
            const s = document.getElementById(`modSubs_${memberId}_${key}`);
            if (s) s.classList.remove('open');
        }
    });

    // Toggle this one
    header.classList.toggle('open', !isOpen);
    subs.classList.toggle('open', !isOpen);
}

/* ── Update ON/OFF label + sync master toggle ───────────── */
function updateSubStatus(cb, memberId, moduleKey) {
    // Update the ON/OFF label next to this toggle
    const statusEl = cb.nextElementSibling;
    if (statusEl) statusEl.textContent = cb.checked ? 'ON' : 'OFF';

    // Sync the module master checkbox
    syncModMaster(memberId, moduleKey);
}

/* ── Sync module master toggle ──────────────────────────── */
function syncModMaster(memberId, moduleKey) {
    const subs   = document.querySelectorAll(`.sub-${memberId}-${moduleKey}`);
    const allOn  = Array.from(subs).every(s => s.checked);
    const master = document.getElementById(`modAll_${memberId}_${moduleKey}`);
    if (master) master.checked = allOn;
}

/* ── Toggle ALL subs in a module ────────────────────────── */
function toggleModuleAll(masterCb, memberId, moduleKey) {
    const state = masterCb.checked;
    document.querySelectorAll(`.sub-${memberId}-${moduleKey}`).forEach(cb => {
        cb.checked = state;
        const statusEl = cb.nextElementSibling;
        if (statusEl) statusEl.textContent = state ? 'ON' : 'OFF';
    });
}

/* ── Bulk: Grant / Revoke ALL in the entire card ─────────── */
function bulkAll(cardId, state) {
    document.querySelectorAll(`#${cardId} .sub-toggle`).forEach(cb => {
        cb.checked = state;
        const statusEl = cb.nextElementSibling;
        if (statusEl) statusEl.textContent = state ? 'ON' : 'OFF';
    });
    document.querySelectorAll(`#${cardId} .mod-all-toggle`).forEach(m => m.checked = state);
}

/* ── SweetAlert flash messages ──────────────────────────── */
@if(session('success'))
    Swal.fire({
        icon: 'success',
        title: 'Permissions Saved!',
        html: {!! json_encode(session('success')) !!},
        confirmButtonColor: '#8E44AD',
        timer: 3000,
        showConfirmButton: false,
        timerProgressBar: true
    });
@endif

@if(session('error'))
    Swal.fire({
        icon: 'error',
        title: 'Update Failed',
        text: "{{ session('error') }}",
        confirmButtonColor: '#8E44AD'
    });
@endif
</script>
@endsection