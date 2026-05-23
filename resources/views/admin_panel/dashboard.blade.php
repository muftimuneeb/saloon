@extends('layouts.admin')
@section('title', 'Dashboard')

@section('content')
<style>
    /* ─── METRIC CARDS ─── */
    .stat-card {
        background: var(--cn-card); border: 1px solid var(--cn-border); border-radius: 20px;
        padding: 24px; position: relative; overflow: hidden;
        transition: all 0.35s cubic-bezier(0.4,0,0.2,1);
        display: block; text-decoration: none !important; height: 100%;
        box-shadow: 0 4px 15px var(--cp-glow2);
    }
    .stat-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px var(--cp-glow); border-color: var(--cp-light); }
    .stat-icon-circle { width: 54px; height: 54px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }
    .stat-sales  { border-bottom: 4px solid var(--cp); }
    .stat-sales  .stat-icon-circle { background: var(--cp-xlight); color: var(--cp); }
    .stat-week   { border-bottom: 4px solid var(--cp-hover); }
    .stat-week   .stat-icon-circle { background: var(--cp-xxlight); color: var(--cp-hover); }
    .stat-dues   { border-bottom: 4px solid var(--c-accent); }
    .stat-dues   .stat-icon-circle { background: rgba(232,67,147,0.1); color: var(--c-accent); }
    .stat-clients{ border-bottom: 4px solid var(--c-secondary); }
    .stat-clients .stat-icon-circle { background: rgba(247,143,179,0.1); color: var(--c-secondary); }
    .stat-label  { font-size: 11px; font-weight: 700; color: var(--ct-muted); text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px; }
    .stat-value  { font-size: 28px; font-weight: 800; color: var(--ct-heading); letter-spacing: -0.5px; line-height: 1.2; }
    .stat-value.text-accent { color: var(--c-accent) !important; }

    /* ─── SECTION HEADER ─── */
    .action-header { font-size: 12px; font-weight: 800; color: var(--ct-muted); text-transform: uppercase; letter-spacing: 2px; margin: 45px 0 20px; display: flex; align-items: center; gap: 15px; }
    .action-header::after { content: ""; flex: 1; height: 1px; background: linear-gradient(90deg, var(--cn-border), transparent); }

    /* ─── QUICK ACTION CARDS ─── */
    .action-card { background: var(--cn-card); border: 1px solid var(--cn-border); border-radius: 20px; padding: 30px 20px; text-align: center; transition: all 0.3s ease; cursor: pointer; display: flex; flex-direction: column; align-items: center; justify-content: center; text-decoration: none !important; height: 100%; }
    .action-card:hover { background: var(--cp-xxlight); border-color: var(--cp); transform: scale(1.03); box-shadow: 0 15px 30px var(--cp-glow); }
    .action-card i { font-size: 32px; margin-bottom: 15px; transition: transform 0.3s; }
    .action-card:hover i { transform: rotate(-5deg) scale(1.1); }
    .action-card h6 { font-size: 15px; font-weight: 700; color: var(--ct-heading); margin-bottom: 6px; }
    .action-card p  { font-size: 12px; color: var(--ct-muted); margin-bottom: 0; line-height: 1.5; }
    .action-primary { background: linear-gradient(135deg, var(--cd) 0%, var(--cp-dark) 100%); border: none; }
    .action-primary h6, .action-primary i, .action-primary p { color: #ffffff !important; }
    .action-primary:hover { background: linear-gradient(135deg, var(--cp-dark) 0%, var(--cp) 100%); box-shadow: 0 15px 35px var(--cp-glow); }

    /* ─── DASHBOARD FOOTER ─── */
    .dashboard-footer { margin-top: 60px; padding: 25px 0; border-top: 1px dashed var(--cn-border); text-align: center; }
    .welcome-msg { font-family: 'Cormorant Garamond', serif; font-size: 22px; font-style: italic; font-weight: 700; color: var(--cd); }
    .welcome-msg span { color: var(--cp); }
    .status-badge { display: inline-flex; align-items: center; background: #fff; padding: 6px 15px; border-radius: 50px; border: 1px solid var(--cn-border); font-size: 10px; font-weight: 700; color: var(--ct-muted); text-transform: uppercase; letter-spacing: 1px; margin-top: 10px; }
    .status-dot { width: 8px; height: 8px; background: #27ae60; border-radius: 50%; margin-right: 8px; box-shadow: 0 0 10px rgba(39,174,96,0.4); animation: pulse-dot 2s infinite; }
    @keyframes pulse-dot { 0%{opacity:1;transform:scale(1)} 50%{opacity:0.5;transform:scale(1.2)} 100%{opacity:1;transform:scale(1)} }

    /* ─── STAFF DASHBOARD ─── */
    .staff-hero {
        background: linear-gradient(135deg, var(--cd) 0%, var(--cp-dark) 60%, var(--cp) 100%);
        border-radius: 24px;
        padding: 40px 48px;
        color: #fff;
        margin-bottom: 32px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 40px var(--cp-glow);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
    }
    .staff-hero::before {
        content: '';
        position: absolute;
        top: -80px; right: -80px;
        width: 260px; height: 260px;
        border-radius: 50%;
        background: rgba(255,255,255,0.04);
        pointer-events: none;
    }
    .staff-hero::after {
        content: '';
        position: absolute;
        bottom: -60px; left: 30%;
        width: 180px; height: 180px;
        border-radius: 50%;
        background: rgba(232,67,147,0.12);
        pointer-events: none;
    }
    .staff-hero-left { position: relative; z-index: 1; }
    .staff-hero-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: rgba(232,67,147,0.25);
        border: 1px solid rgba(232,67,147,0.4);
        color: var(--c-secondary);
        font-size: 10px; font-weight: 800;
        letter-spacing: 2px; text-transform: uppercase;
        padding: 5px 14px; border-radius: 20px;
        margin-bottom: 16px;
    }
    .staff-hero h2 {
        font-family: 'Cormorant Garamond', serif;
        font-style: italic; font-size: 36px; font-weight: 700;
        margin-bottom: 6px; color: #fff;
    }
    .staff-hero p { font-size: 13px; color: rgba(255,255,255,0.6); margin: 0; }
    .staff-hero-right {
        position: relative; z-index: 1;
        text-align: right; flex-shrink: 0;
    }
    .staff-hero-right .hero-stat-label {
        font-size: 10px; font-weight: 700; color: rgba(255,255,255,0.5);
        text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 4px;
    }
    .staff-hero-right .hero-stat-value {
        font-size: 28px; font-weight: 800; color: #fff;
    }

    /* ─── STAFF QUICK TILES ─── */
    .staff-tile {
        border-radius: 20px;
        padding: 32px 24px;
        text-decoration: none !important;
        transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        height: 100%;
        min-height: 180px;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        border: none;
        width: 100%;
    }
    .staff-tile::before {
        content: '';
        position: absolute;
        top: -30px; right: -30px;
        width: 100px; height: 100px;
        border-radius: 50%;
        background: rgba(255,255,255,0.08);
        pointer-events: none;
    }
    .staff-tile i { font-size: 38px; margin-bottom: 14px; position: relative; z-index: 1; transition: transform 0.3s; }
    .staff-tile:hover i { transform: scale(1.15) rotate(-5deg); }
    .staff-tile span { font-size: 16px; font-weight: 800; position: relative; z-index: 1; display: block; margin-bottom: 5px; }
    .staff-tile small { font-size: 12px; opacity: 0.75; position: relative; z-index: 1; }
    .staff-tile:hover { transform: translateY(-6px); }

    .tile-primary {
        background: var(--c-accent);
        color: #fff !important;
        box-shadow: 0 8px 28px rgba(232,67,147,0.35);
    }
    .tile-primary:hover { box-shadow: 0 16px 44px rgba(232,67,147,0.5); }

    .tile-purple {
        background: linear-gradient(135deg, var(--cp-dark), var(--cp));
        color: #fff !important;
        box-shadow: 0 8px 28px var(--cp-glow);
    }
    .tile-purple:hover { box-shadow: 0 16px 44px rgba(142,68,173,0.5); }

    /* ─── STAFF SECONDARY LINKS ─── */
    .staff-link-card {
        background: var(--cn-card);
        border: 1px solid var(--cn-border);
        border-radius: 16px;
        padding: 20px 22px;
        display: flex;
        align-items: center;
        gap: 16px;
        text-decoration: none !important;
        transition: all 0.25s;
        height: 100%;
    }
    .staff-link-card:hover {
        background: var(--cp-xxlight);
        border-color: var(--cp);
        box-shadow: 0 8px 24px var(--cp-glow2);
        transform: translateY(-3px);
    }
    .staff-link-icon {
        width: 50px; height: 50px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
        flex-shrink: 0;
    }
    .staff-link-text strong {
        display: block;
        font-size: 14px; font-weight: 700;
        color: var(--ct-heading); margin-bottom: 3px;
    }
    .staff-link-text small { font-size: 12px; color: var(--ct-muted); }
    .staff-link-arrow {
        margin-left: auto;
        font-size: 11px;
        color: var(--cp-light);
        flex-shrink: 0;
    }

    /* ─── SECTION DIVIDER ─── */
    .staff-section-label {
        font-size: 11px; font-weight: 800;
        color: var(--ct-muted); text-transform: uppercase;
        letter-spacing: 2px; margin: 32px 0 16px;
        display: flex; align-items: center; gap: 12px;
    }
    .staff-section-label::after {
        content: ''; flex: 1; height: 1px;
        background: linear-gradient(90deg, var(--cn-border), transparent);
    }

    /* ─── STAFF FOOTER ─── */
    .staff-footer {
        margin-top: 50px;
        padding: 24px;
        background: var(--cn-card);
        border: 1px solid var(--cn-border);
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 12px;
    }
    .staff-footer .foot-left { font-family: 'Cormorant Garamond', serif; font-style: italic; font-size: 18px; font-weight: 700; color: var(--cd); }
    .staff-footer .foot-left span { color: var(--cp); }
    .staff-footer .foot-right { font-size: 10px; font-weight: 700; color: var(--ct-muted); text-transform: uppercase; letter-spacing: 1px; }

    @media (max-width: 768px) {
        .staff-hero { flex-direction: column; padding: 28px 24px; text-align: center; }
        .staff-hero-right { text-align: center; }
        .stat-value { font-size: 22px; }
    }
</style>

<div class="container-fluid px-0">

@if(Auth::user()->isAdmin())
{{-- ══════════════════════════════════════════
     ADMIN VIEW
══════════════════════════════════════════ --}}

    <div class="row g-4">
        <div class="col-12 col-md-6 col-xl-3">
            <a href="javascript:void(0)" class="stat-card stat-sales page-link" data-url="{{ route('reports.daily') }}">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label">Daily Revenue</div>
                        <div class="stat-value">Rs. {{ number_format($today_revenue, 0) }}</div>
                    </div>
                    <div class="stat-icon-circle"><i class="fas fa-coins"></i></div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <a href="javascript:void(0)" class="stat-card stat-week page-link" data-url="{{ route('reports.daily') }}">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label">Weekly Performance</div>
                        <div class="stat-value">Rs. {{ number_format($weekly_revenue, 0) }}</div>
                    </div>
                    <div class="stat-icon-circle"><i class="fas fa-chart-bar"></i></div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <a href="javascript:void(0)" class="stat-card stat-dues page-link" data-url="{{ route('customers.index') }}">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label">Unpaid Balance</div>
                        <div class="stat-value text-accent">Rs. {{ number_format($total_dues, 0) }}</div>
                    </div>
                    <div class="stat-icon-circle"><i class="fas fa-receipt"></i></div>
                </div>
            </a>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <a href="javascript:void(0)" class="stat-card stat-clients page-link" data-url="{{ route('customers.index') }}">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="stat-label">Active Clients</div>
                        <div class="stat-value">{{ number_format($total_customers) }}</div>
                    </div>
                    <div class="stat-icon-circle"><i class="fas fa-spa"></i></div>
                </div>
            </a>
        </div>
    </div>

    <div class="action-header">Business Management</div>
    <div class="row g-4">
        <div class="col-6 col-lg-3">
            <a href="javascript:void(0)" class="action-card action-primary page-link" data-url="{{ route('bills.create') }}">
                <i class="fas fa-plus-circle"></i>
                <h6>Create Bill</h6>
                <p class="d-none d-sm-block">Launch billing terminal</p>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="javascript:void(0)" class="action-card page-link" data-url="{{ route('ledger.index') }}">
                <i class="fas fa-swatchbook" style="color: var(--cp);"></i>
                <h6>Financial Ledger</h6>
                <p class="d-none d-sm-block">Audit cash & payments</p>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="javascript:void(0)" class="action-card page-link" data-url="{{ route('expenses.index') }}">
                <i class="fas fa-funnel-dollar" style="color: var(--c-accent);"></i>
                <h6>Add Expense</h6>
                <p class="d-none d-sm-block">Record saloon outflows</p>
            </a>
        </div>
        <div class="col-6 col-lg-3">
            <a href="javascript:void(0)" class="action-card page-link" data-url="{{ route('reports.daily') }}">
                <i class="fas fa-file-invoice" style="color: var(--cp-hover);"></i>
                <h6>Business Reports</h6>
                <p class="d-none d-sm-block">Export daily summaries</p>
            </a>
        </div>
    </div>

    <div class="dashboard-footer">
        <div class="welcome-msg">Good Day, <span>{{ Auth::user()->name }}</span></div>
        <div class="status-badge"><span class="status-dot"></span> System Status: Secured & Operational</div>
        <div class="mt-2" style="font-size:10px; color:var(--ct-muted); letter-spacing:1px;">ABSHAR BEAUTY SALOON — VERSION 7.0</div>
    </div>

@else
{{-- ══════════════════════════════════════════
     STAFF VIEW — Professional Redesign
══════════════════════════════════════════ --}}

    {{-- Hero Banner --}}
    <div class="staff-hero">
        <div class="staff-hero-left">
            <div class="staff-hero-badge">
                <i class="fas fa-user-tag"></i> Staff Member
            </div>
            <h2>Welcome, {{ Auth::user()->name }}!</h2>
            <p>{{ date('l, d F Y') }} &nbsp;·&nbsp; Abshar Beauty Saloon</p>
        </div>
        <div class="staff-hero-right">
            <div class="hero-stat-label">Today's Date</div>
            <div class="hero-stat-value">{{ date('d M') }}</div>
        </div>
    </div>

    {{-- Primary Action Tiles --}}
    @php $user = Auth::user(); @endphp

    @php $hasBilling = $user->canAccess('billing'); @endphp
    @php $hasCrm     = $user->canAccess('crm'); @endphp
    @php $hasFinance = $user->canAccess('finance'); @endphp
    @php $hasReports = $user->canAccess('reports'); @endphp
    @php $hasInv     = $user->canAccess('inventory'); @endphp
    @php $hasHr      = $user->canAccess('staff_hr'); @endphp

    {{-- Show primary tiles only for what staff can access --}}
    @if($hasBilling || $hasCrm)
    <div class="staff-section-label">Quick Actions</div>
    <div class="row g-4 mb-2">
        @if($hasBilling)
        <div class="col-12 col-sm-6 col-lg-{{ $hasCrm ? '6' : '12' }}">
            <a href="javascript:void(0)" class="staff-tile tile-primary page-link" data-url="{{ route('bills.create') }}">
                <i class="fas fa-plus-circle"></i>
                <span>Create New Bill</span>
                <small>Generate customer invoice</small>
            </a>
        </div>
        @endif
        @if($hasCrm)
        <div class="col-12 col-sm-6 col-lg-{{ $hasBilling ? '6' : '12' }}">
            <a href="javascript:void(0)" class="staff-tile tile-purple page-link" data-url="{{ route('customers.index') }}">
                <i class="fas fa-users"></i>
                <span>Client Directory</span>
                <small>View & manage clients</small>
            </a>
        </div>
        @endif
    </div>
    @endif

    {{-- Secondary Links --}}
    @php
        $links = [];
        if($hasBilling) {
            $links[] = ['url' => route('bills.library'), 'icon' => 'fa-file-invoice', 'bg' => 'var(--cp-xlight)', 'color' => 'var(--cp)', 'title' => 'Invoice Archive', 'sub' => 'View all past invoices'];
            $links[] = ['url' => route('bills.create'),  'icon' => 'fa-receipt',      'bg' => 'rgba(232,67,147,0.1)', 'color' => 'var(--c-accent)', 'title' => 'Quick Bill', 'sub' => 'Fast invoice generation'];
        }
        if($hasFinance)  $links[] = ['url' => route('ledger.index'),   'icon' => 'fa-book',        'bg' => 'var(--cp-xxlight)', 'color' => 'var(--cp-dark)',   'title' => 'Master Ledger',   'sub' => 'Cash flow overview'];
        if($hasReports)  $links[] = ['url' => route('reports.daily'),  'icon' => 'fa-chart-pie',   'bg' => 'rgba(142,68,173,0.08)', 'color' => 'var(--cp)',    'title' => 'Financial Reports','sub' => 'Daily & weekly stats'];
        if($hasInv)      $links[] = ['url' => route('services.index'), 'icon' => 'fa-box-open',    'bg' => 'rgba(247,143,179,0.12)', 'color' => 'var(--c-secondary)', 'title' => 'Inventory', 'sub' => 'Services & products'];
        if($hasHr)       $links[] = ['url' => route('staff.index'),    'icon' => 'fa-user-tie',    'bg' => 'var(--cp-xlight)', 'color' => 'var(--cp-dark)',   'title' => 'Staff & HR',      'sub' => 'Performance & expenses'];
    @endphp

    @if(count($links) > 0)
    <div class="staff-section-label">My Modules</div>
    <div class="row g-3">
        @foreach($links as $link)
        <div class="col-12 col-sm-6 col-lg-4">
            <a href="javascript:void(0)" class="staff-link-card page-link" data-url="{{ $link['url'] }}">
                <div class="staff-link-icon" style="background:{{ $link['bg'] }}; color:{{ $link['color'] }};">
                    <i class="fas {{ $link['icon'] }}"></i>
                </div>
                <div class="staff-link-text">
                    <strong>{{ $link['title'] }}</strong>
                    <small>{{ $link['sub'] }}</small>
                </div>
                <i class="fas fa-chevron-right staff-link-arrow"></i>
            </a>
        </div>
        @endforeach
    </div>
    @endif

   

@endif
</div>
@endsection