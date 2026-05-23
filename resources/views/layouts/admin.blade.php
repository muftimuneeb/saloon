<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>@yield('title') | Abshar Beauty Saloon</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon"             type="image/jpeg" href="{{ asset('assets/images/logo.jpeg') }}">
    <link rel="shortcut icon"    type="image/jpeg" href="{{ asset('assets/images/logo.jpeg') }}">
    <link rel="apple-touch-icon"                   href="{{ asset('assets/images/logo.jpeg') }}">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600;1,700&display=swap" rel="stylesheet">

    @stack('styles')

    <style>
        :root {
            --cp:           #8E44AD;
            --cp-hover:     #9B59B6;
            --cp-dark:      #71368A;
            --cp-light:     #D2B4DE;
            --cp-xlight:    #F2EAF4;
            --cp-xxlight:   #F8F5FB;
            --cp-glow:      rgba(142, 68, 173, 0.28);
            --cp-glow2:     rgba(142, 68, 173, 0.10);
            --ct-heading:   #2C2C2C;
            --ct-body:      #2C2C2C;
            --ct-muted:     #6c757d;
            --ct-soft:      #9B59B6;
            --c-secondary:  #F78FB3;
            --c-accent:     #E84393;
            --cd:           #2C1A32;
            --cd-card:      #3B2242;
            --cd-border:    rgba(142, 68, 173, 0.18);
            --cd-text:      rgba(248, 245, 251, 0.65);
            --cd-text-on:   #F8F5FB;
            --cn-bg:        #F8F5FB;
            --cn-card:      #FFFFFF;
            --cn-border:    #D7BDE2;
            --cn-hover:     #F2EAF4;
            --sw: 280px;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body { height: 100%; overflow-x: hidden; background: var(--cn-bg); font-family: 'Outfit', sans-serif; color: var(--ct-body); }

        .fas, .fa-solid, .fa-regular, .fa-brands {
            font-family: "Font Awesome 6 Free", "Font Awesome 6 Brands" !important;
            font-weight: 900; display: inline-block; font-style: normal;
            font-variant: normal; text-rendering: auto; -webkit-font-smoothing: antialiased;
        }

        #wrapper { display: flex; width: 100%; height: 100vh; overflow: hidden; }

        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--cn-border); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--cp-light); }
        * { scrollbar-width: thin; scrollbar-color: var(--cn-border) transparent; }

        /* ── SIDEBAR ── */
        #sidebar {
            min-width: var(--sw); max-width: var(--sw); height: 100vh;
            background: var(--cd); display: flex; flex-direction: column;
            transition: margin 0.3s cubic-bezier(0.4,0,0.2,1);
            z-index: 1100; overflow: hidden; flex-shrink: 0;
            border-right: 1px solid var(--cd-border);
        }

        @media (min-width: 992px) { #wrapper.toggled #sidebar { margin-left: calc(-1 * var(--sw)); } }
        @media (max-width: 991.98px) {
            #sidebar { position: fixed; left: 0; top: 0; margin-left: calc(-1 * var(--sw)); width: var(--sw); }
            #wrapper.toggled #sidebar { margin-left: 0; }
            #sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(44, 26, 50, 0.72); z-index: 1050; backdrop-filter: blur(3px); }
            #wrapper.toggled #sidebar-overlay { display: block; }
        }
        
        @media (max-width: 380px) {
            :root { --sw: 250px; }
        }

        /* ── BRAND ── */
        .brand-container { flex-shrink: 0; border-bottom: 1px solid var(--cd-border); }
        .brand-logo-link { display: flex; flex-direction: column; align-items: center; padding: 22px 20px 16px; text-decoration: none !important; cursor: pointer; }
        .brand-logo-frame { width: 84px; height: 84px; border-radius: 50%; background: var(--cn-card); overflow: hidden; flex-shrink: 0; box-shadow: 0 0 0 3px var(--cp), 0 0 0 6px rgba(142,68,173,0.20), 0 10px 30px rgba(142,68,173,0.40); }
        .brand-logo-frame img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .brand-text { margin-top: 13px; text-align: center; }
        .brand-name { font-family: 'Cormorant Garamond', Georgia, serif; font-style: italic; font-weight: 700; font-size: 18px; color: var(--cd-text-on); display: block; line-height: 1.2; }
        .brand-tagline { font-size: 9px; font-weight: 600; color: var(--c-secondary); text-transform: uppercase; letter-spacing: 2.5px; display: block; margin-top: 5px; }

        /* ── QUICK ACTIONS ── */
        .quick-actions { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; padding: 12px 14px; border-bottom: 1px solid var(--cd-border); }
        .quick-btn { display: flex; align-items: center; justify-content: center; gap: 6px; padding: 10px; border-radius: 9px; font-size: 12px; font-weight: 700; text-decoration: none !important; cursor: pointer; transition: all 0.2s; border: 1px solid transparent; }
        .qb-dash { background: var(--cp-glow2); color: var(--cd-text) !important; border: 1px solid rgba(142,68,173,0.22); }
        .qb-dash:hover, .qb-dash.active { background: var(--cp-glow); color: var(--cd-text-on) !important; border-color: var(--cp); }
        .qb-bill { background: var(--c-accent) !important; color: #ffffff !important; box-shadow: 0 4px 14px rgba(232, 67, 147, 0.35) !important; border: none !important; }
        .qb-bill:hover { background: #d63384 !important; color: #ffffff !important; transform: translateY(-1px); }

        /* ── MENU ── */
        .menu-scrollable { flex: 1; overflow-y: auto; overflow-x: hidden; padding: 8px 0 24px; }
        .nav-parent, .nav-direct { display: flex; align-items: center; padding: 11px 18px; color: var(--cd-text) !important; text-decoration: none !important; font-size: 13.5px; font-weight: 600; cursor: pointer; border-left: 3px solid transparent; transition: all 0.2s; }
        .nav-parent:hover, .nav-direct:hover, .nav-parent.is-open, .nav-direct.active { background: rgba(142,68,173,0.13); color: var(--cd-text-on) !important; border-left-color: var(--cp); }

        .icon-box { width: 32px; height: 32px; border-radius: 9px; background: rgba(142,68,173,0.09); display: flex; align-items: center; justify-content: center; margin-right: 11px; flex-shrink: 0; font-size: 13px; color: rgba(248,245,251,0.6); transition: all 0.2s; }
        .nav-parent.is-open .icon-box, .nav-direct.active .icon-box { background: rgba(142,68,173,0.24); color: var(--cp-light); }
        .chevron { font-size: 9px; color: rgba(248,245,251,0.22); transition: transform 0.25s; margin-left: auto; flex-shrink: 0; }
        .nav-parent.is-open .chevron { transform: rotate(90deg); color: var(--c-secondary); }

        .nav-submenu { list-style: none; padding: 3px 0; margin: 0; display: none; background: rgba(0,0,0,0.14); border-left: 2px solid rgba(142,68,173,0.28); margin-left: 22px; }
        .nav-submenu li a { display: flex; align-items: center; padding: 8px 16px 8px 26px; font-size: 12.5px; color: rgba(248,245,251,0.48) !important; text-decoration: none !important; position: relative; transition: all 0.15s; font-weight: 500; }
        .nav-submenu li a:hover { color: var(--cd-text-on) !important; background: rgba(142,68,173,0.08); }
        .nav-submenu li a.active { color: var(--cp-light) !important; font-weight: 700; background: rgba(142,68,173,0.10); }
        .nav-submenu li a.active::before { content: ''; position: absolute; left: 9px; width: 6px; height: 6px; border-radius: 50%; background: var(--cp); box-shadow: 0 0 8px var(--cp-glow); }
        .nav-divider { border: none; border-top: 1px solid var(--cd-border); margin: 5px 16px; }

        .sidebar-empty-msg {
            margin: 20px 14px;
            background: rgba(142,68,173,0.08);
            border: 1px solid rgba(142,68,173,0.18);
            border-radius: 12px;
            padding: 16px;
            text-align: center;
        }
        .sidebar-empty-msg i { font-size: 24px; color: rgba(248,245,251,0.2); margin-bottom: 8px; display: block; }
        .sidebar-empty-msg p { font-size: 11.5px; color: rgba(248,245,251,0.4); margin: 0; line-height: 1.5; }

        #content { flex: 1; display: flex; flex-direction: column; height: 100vh; min-width: 0; outline: none !important; border: none !important; }
        .app-topbar { background: var(--cd); height: 60px; display: flex; align-items: center; justify-content: space-between; padding: 0 24px; z-index: 100; flex-shrink: 0; border-bottom: 1px solid var(--cd-border); }
        .topbar-brand-name { font-family: 'Cormorant Garamond', serif; font-style: italic; font-size: 16px; font-weight: 700; color: var(--cd-text-on); }
        .topbar-user { font-size: 13px; font-weight: 600; color: rgba(248,245,251,0.75); }
        #menu-toggle { background: var(--cp-glow2); border: 1px solid rgba(142,68,173,0.25) !important; border-radius: 8px; padding: 7px 11px; color: var(--c-secondary); cursor: pointer; }
        .btn-logout { background: transparent; border: 1px solid rgba(142,68,173,0.38) !important; color: var(--cp-light) !important; border-radius: 8px; padding: 5px 16px; font-size: 12px; font-weight: 700; cursor: pointer; text-transform: uppercase; }

        #content-area { flex: 1; overflow-y: auto; padding: 26px 28px; background: var(--cn-bg); outline: none !important; border: none !important; }

        #page-loader { position: fixed; top: 0; left: 0; height: 3px; width: 0%; background: linear-gradient(90deg, var(--cp-dark), var(--cp), var(--cp-hover), var(--cp-light)); z-index: 99999; opacity: 0; pointer-events: none; transition: width 0.25s ease; }
        #page-loader.active { opacity: 1; }

        .perm-alert { background: rgba(232,67,147,0.1); border: 1px solid rgba(232,67,147,0.3); border-radius: 10px; padding: 12px 18px; color: var(--c-accent); font-size: 13px; font-weight: 600; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }

        @media (max-width: 768px) {
            #content-area { padding: 15px 12px; }
            .app-topbar { padding: 0 12px; }
            .topbar-user { font-size: 12px; }
            .btn-logout { padding: 5px 10px; font-size: 11px; }
        }

        @media (max-width: 480px) {
            .topbar-user span.d-user-name { display: none; } 
            .topbar-user { font-size: 11px; }
            .btn-logout { padding: 4px 8px; font-size: 10px; }
        }
    </style>
</head>
<body>

<div id="page-loader"></div>

<div id="wrapper">
    <div id="sidebar-overlay"></div>

    <nav id="sidebar">
        <div class="brand-container">
            <a href="javascript:void(0)" class="brand-logo-link page-link" data-url="{{ route('dashboard') }}">
                <div class="brand-logo-frame">
                    <img src="{{ asset('assets/images/logo.jpeg') }}" alt="Abshar Beauty Saloon">
                </div>
                <div class="brand-text">
                    <span class="brand-name">Abshar Beauty Saloon</span>
                    <span class="brand-tagline">Management System</span>
                </div>
            </a>
        </div>

        <div class="quick-actions">
            <a href="javascript:void(0)" class="quick-btn qb-dash page-link" data-url="{{ route('dashboard') }}">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            @if(Auth::user()->canAccess('billing'))
            <a href="javascript:void(0)" class="quick-btn qb-bill page-link" data-url="{{ route('bills.create') }}">
                <i class="fas fa-plus-circle"></i> New Bill
            </a>
            @endif
        </div>

        <div class="menu-scrollable">

            @php
                $hasAnyMenu = false;
            @endphp

            {{-- ── FINANCE ── --}}
            @if(Auth::user()->canAccess('finance'))
            @php $hasAnyMenu = true; @endphp
            <div class="nav-group">
                <div class="nav-parent" data-group="finance">
                    <div class="icon-box"><i class="fas fa-file-invoice-dollar"></i></div>
                    <span>Finance</span>
                    <i class="fas fa-chevron-right chevron"></i>
                </div>
                <ul class="nav-submenu" id="group-finance">
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('ledger.index') }}">Ledger</a></li>
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('bills.library') }}">Archive</a></li>
                </ul>
            </div>
            <hr class="nav-divider">
            @endif

            {{-- ── CUSTOMERS ── --}}
            @if(Auth::user()->canAccess('crm'))
            @php $hasAnyMenu = true; @endphp
            <div class="nav-group">
                <div class="nav-parent" data-group="crm">
                    <div class="icon-box"><i class="fas fa-users"></i></div>
                    <span>Customers</span>
                    <i class="fas fa-chevron-right chevron"></i>
                </div>
                <ul class="nav-submenu" id="group-crm">
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('customers.index') }}">Clients</a></li>
                    @if(Auth::user()->canAccess('billing'))
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('bills.create') }}">New Bill</a></li>
                    @endif
                </ul>
            </div>
            <hr class="nav-divider">
            @endif

            {{-- ── BILLING SHORTCUT ── --}}
            @if(Auth::user()->canAccess('billing') && !Auth::user()->canAccess('crm') && !Auth::user()->isAdmin())
            @php $hasAnyMenu = true; @endphp
            <div class="nav-group">
                <div class="nav-parent" data-group="billing">
                    <div class="icon-box"><i class="fas fa-file-invoice"></i></div>
                    <span>Billing</span>
                    <i class="fas fa-chevron-right chevron"></i>
                </div>
                <ul class="nav-submenu" id="group-billing">
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('bills.create') }}">New Bill</a></li>
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('bills.library') }}">Archive</a></li>
                </ul>
            </div>
            <hr class="nav-divider">
            @endif

            {{-- ── INVENTORY ── --}}
            @if(Auth::user()->canAccess('inventory'))
            @php $hasAnyMenu = true; @endphp
            <div class="nav-group">
                <div class="nav-parent" data-group="inventory">
                    <div class="icon-box"><i class="fas fa-box-open"></i></div>
                    <span>Inventory</span>
                    <i class="fas fa-chevron-right chevron"></i>
                </div>
                <ul class="nav-submenu" id="group-inventory">
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('services.index') }}">Services</a></li>
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('products.index') }}">Products</a></li>
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('packages.index') }}">Packages</a></li>
                </ul>
            </div>
            <hr class="nav-divider">
            @endif

            {{-- ── STAFF ── --}}
            @if(Auth::user()->canAccess('staff_hr'))
            @php $hasAnyMenu = true; @endphp
            <div class="nav-group">
                <div class="nav-parent" data-group="staff">
                    <div class="icon-box"><i class="fas fa-user-tie"></i></div>
                    <span>Staff</span>
                    <i class="fas fa-chevron-right chevron"></i>
                </div>
                <ul class="nav-submenu" id="group-staff">
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('staff.index') }}">Performance</a></li>
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('expenses.index') }}">Expenses</a></li>
                </ul>
            </div>
            <hr class="nav-divider">
            @endif

            {{-- ── REPORTS ── --}}
            @if(Auth::user()->canAccess('reports'))
            @php $hasAnyMenu = true; @endphp
            <div class="nav-direct page-link" data-url="{{ route('reports.daily') }}">
                <div class="icon-box"><i class="fas fa-chart-pie"></i></div>
                <span>Reports</span>
            </div>
            <hr class="nav-divider">
            @endif

            {{-- ── SETTINGS ── --}}
            @if(Auth::user()->canAccess('settings'))
            @php $hasAnyMenu = true; @endphp
            <div class="nav-group">
                <div class="nav-parent" data-group="settings">
                    <div class="icon-box"><i class="fas fa-cog"></i></div>
                    <span>Settings</span>
                    <i class="fas fa-chevron-right chevron"></i>
                </div>
                <ul class="nav-submenu" id="group-settings">
                    <li><a href="javascript:void(0)" class="page-link" data-url="{{ route('roles.index') }}">Permissions</a></li>
                </ul>
            </div>
            @endif

            @if(!$hasAnyMenu && !Auth::user()->isAdmin())
            <div class="sidebar-empty-msg">
                <i class="fas fa-lock"></i>
                <p>Use the buttons above to create bills or go to dashboard.</p>
            </div>
            @endif

        </div>
    </nav>

    <div id="content">
        <header class="app-topbar">
            <div class="d-flex align-items-center gap-2 gap-md-3">
                <button id="menu-toggle" type="button"><i class="fas fa-bars"></i></button>
                <span class="topbar-brand-name d-none d-md-block">Abshar Beauty Saloon</span>
            </div>
            <div class="d-flex align-items-center gap-2 gap-md-3">
                @if(Auth::user()->isAdmin())
                    <span class="badge" style="font-size:10px; font-weight:700; background: rgba(232,67,147,0.15); color: var(--c-secondary); border: 1px solid rgba(232,67,147,0.25); text-transform:uppercase; letter-spacing:1px; border-radius: 20px; padding: 4px 10px;">
                        <i class="fas fa-shield-alt"></i> <span class="d-none d-sm-inline">Admin</span>
                    </span>
                @else
                    <span class="badge" style="font-size:10px; font-weight:700; background: var(--cp-glow2); color: var(--cp-light); border: 1px solid var(--cd-border); text-transform:uppercase; letter-spacing:1px; border-radius: 20px; padding: 4px 10px;">
                        <i class="fas fa-user-tag"></i> <span class="d-none d-sm-inline">Staff</span>
                    </span>
                @endif
                <span class="topbar-user">
                    <i class="fas fa-user-circle me-1" style="color:var(--cp);font-size:14px;"></i>
                    <span class="d-user-name">{{ Auth::user()->name }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">Logout</button>
                </form>
            </div>
        </header>

        <div id="content-area">
            @if(session('permission_error'))
            <div class="perm-alert">
                <i class="fas fa-lock"></i>
                {{ session('permission_error') }}
            </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script>
$(function () {
    function showLoader() { $('#page-loader').addClass('active').css('width', '42%'); }
    function hideLoader() {
        $('#page-loader').css('width', '100%');
        setTimeout(function () { $('#page-loader').removeClass('active').css('width', '0%'); }, 300);
    }

    function syncActive(url) {
        $('.nav-submenu').hide();
        $('.nav-parent').removeClass('is-open');
        $('.nav-submenu li a, .nav-direct, .quick-btn').removeClass('active');

        $('.page-link').each(function () {
            var target = $(this).data('url');
            if (!target || target === 'javascript:void(0)') return;
            var cleanUrl    = url.split('?')[0].replace(/\/$/, '');
            var cleanTarget = target.split('?')[0].replace(/\/$/, '');
            if (cleanUrl === cleanTarget) {
                $(this).addClass('active');
                var $submenu = $(this).closest('.nav-submenu');
                if ($submenu.length) {
                    var groupId = $submenu.attr('id').replace('group-', '');
                    var $parent = $('.nav-parent[data-group="' + groupId + '"]');
                    $parent.addClass('is-open');
                    $submenu.show();
                }
            }
        });
    }

    function loadPage(url) {
        if (!url || url === 'javascript:void(0)') return;
        showLoader();
        $.ajax({
            url: url, type: 'GET', cache: false,
            success: function (html) {
                var $temp    = $('<div>').append($.parseHTML(html, document, true));
                var newTitle = $temp.find('title').text() || $temp.filter('title').text();
                if (newTitle) document.title = newTitle;
                
                var newContent = $temp.find('#content-area').html();
                if (newContent) {
                    $('#content-area').html(newContent);
                } else {
                    window.location.href = url;
                }
                
                window.history.pushState({ url: url }, '', url);
                syncActive(url);
                window.initDataTables();
                hideLoader();
                $('#content-area').scrollTop(0);
                if ($(window).width() < 992) $('#wrapper').removeClass('toggled');
            },
            error: function () {
                hideLoader();
                Swal.fire({ icon: 'error', title: 'Connection Error', text: 'Could not load page.', confirmButtonColor: '#8E44AD' });
            }
        });
    }

    $(document).on('click', '.page-link', function (e) {
        e.preventDefault();
        loadPage($(this).data('url'));
    });

    $(document).on('click', '.nav-parent', function () {
        var $this = $(this);
        var $sub  = $this.next('.nav-submenu');
        var isOpen = $this.hasClass('is-open');
        $('.nav-parent').not($this).removeClass('is-open');
        $('.nav-submenu').not($sub).slideUp(200);
        if (isOpen) { $this.removeClass('is-open'); $sub.slideUp(200); }
        else         { $this.addClass('is-open');    $sub.slideDown(200); }
    });

    $('#menu-toggle, #sidebar-overlay').on('click', function () { $('#wrapper').toggleClass('toggled'); });

    window.initDataTables = function () {
        $('.table:not(.dataTable):not(.no-datatable)').each(function () {
            if ($(this).find('thead').length > 0) {
                $(this).DataTable({
                    pageLength: 10, destroy: true,
                    responsive: true,
                    dom: '<"row mb-2"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6 text-md-end"f>>rt<"row mt-2"<"col-sm-12 col-md-6"i><"col-sm-12 col-md-6 text-md-end"p>>'
                });
            }
        });
    };

    window.onpopstate = function (e) { if (e.state && e.state.url) loadPage(e.state.url); };
    syncActive(window.location.href);
    window.initDataTables();
});
</script>

@stack('scripts')
</body>
</html>