<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name') . ' | Admin')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link href="{{asset('backend/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{asset('backend/css/sb-admin-2.min.css')}}" rel="stylesheet">
    @stack('styles')
    <style>
        :root {
            --bg: #FAF8F5;
            --card: #FFFFFF;
            --surface: #F3EFEA;
            --surface-alt: #EAE4DC;
            --ink: #1C1917;
            --muted: #57534E;
            --subtle: #78716C;
            --border: #E6E0D6;
            --border-strong: #D5CDC1;
            --brand: #1E40AF;
            --brand-hover: #1E3A8A;
            --brand-soft: #EFF4FF;
            --brand-border: #C3D4FE;
            --brand-ring: rgba(30, 64, 175, 0.14);
            --success: #15803D;
            --warning: #B45309;
            --danger: #B91C1C;
            --sidebar-bg: #141210;
            --shadow-card: 0 1px 3px rgba(28, 25, 23, 0.04), 0 1px 2px rgba(28, 25, 23, 0.02);
            --shadow-hover: 0 8px 20px rgba(28, 25, 23, 0.06);
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
            font-size: 14px;
        }
        #wrapper { min-height: 100vh; }
        #wrapper #content-wrapper { background: var(--bg) !important; min-width: 0; }
        .text-gray-800 { color: var(--ink) !important; }
        .text-gray-600, .text-muted { color: var(--muted) !important; }
        .text-primary { color: var(--brand) !important; }

        /* Universal Padded Page Shell (fixes flush edge-to-edge cards on every subpage) */
        .portal-page-shell {
            padding: 4px 28px 40px;
            max-width: 1480px;
            width: 100%;
            margin: 0 auto;
        }
        .portal-page-shell > .container-fluid,
        .portal-page-shell > .container {
            padding-left: 0;
            padding-right: 0;
            max-width: 100%;
        }
        @media (max-width: 767px) {
            .portal-page-shell { padding: 0 16px 28px; }
        }

        /* Sticky Glass Topbar */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: rgba(255, 255, 255, 0.92) !important;
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--border);
            box-shadow: none !important;
            height: 64px;
            padding: 0 28px;
        }
        .topbar .topbar-divider { border-right-color: var(--border); height: 24px; margin: auto 0.75rem; }
        .sticky-footer { background: transparent !important; border-top: 1px solid var(--border); color: var(--subtle); padding: 18px 0; font-size: 12.5px; }
        .topbar-store-pill {
            display: inline-flex; align-items: center; gap: 6px;
            height: 34px; padding: 0 13px; border-radius: 8px;
            background: var(--card); border: 1px solid var(--border-strong);
            color: var(--ink) !important; font-size: 12.5px; font-weight: 600;
            text-decoration: none !important; transition: all 0.15s ease;
        }
        .topbar-store-pill:hover { background: var(--brand-soft); border-color: var(--brand-border); color: var(--brand) !important; }
        .topbar-quick-btn {
            display: inline-flex; align-items: center; gap: 6px;
            height: 34px; padding: 0 13px; border-radius: 8px;
            background: var(--brand); border: 1px solid var(--brand);
            color: #fff !important; font-size: 12.5px; font-weight: 600;
            text-decoration: none !important; transition: background 0.15s ease;
        }
        .topbar-quick-btn:hover { background: var(--brand-hover); border-color: var(--brand-hover); }

        /* Modern SaaS Sidebar */
        .sidebar.bg-slate-900, .bg-gradient-primary, .bg-gradient-info {
            background: var(--sidebar-bg) !important;
            background-image: none !important;
            border-right: 1px solid #26221E;
        }
        @media (min-width: 768px) {
            .sidebar { width: 15.75rem !important; }
            .sidebar .nav-item .nav-link { width: auto !important; text-align: left !important; padding: 0.58rem 0.85rem !important; display: flex; align-items: center; }
            .sidebar .nav-item .nav-link span { font-size: 13.5px !important; display: inline !important; }
            .sidebar .nav-item .nav-link i { font-size: 13.5px !important; margin-right: 0.65rem !important; width: 18px; text-align: center; }
            .sidebar .sidebar-heading { text-align: left !important; }
            .sidebar.toggled { width: 4.5rem !important; }
            .sidebar.toggled .nav-item .nav-link { justify-content: center; padding: 0.7rem !important; }
            .sidebar.toggled .nav-item .nav-link span,
            .sidebar.toggled .sidebar-badge,
            .sidebar.toggled .sidebar-heading,
            .sidebar.toggled .sidebar-footer-card { display: none !important; }
            .sidebar.toggled .nav-item .nav-link i { margin-right: 0 !important; }
        }
        .sidebar .sidebar-brand {
            height: 64px; letter-spacing: -0.02em; text-transform: none;
            font-size: 16.5px; font-weight: 700; color: #FAF8F5;
            border-bottom: 1px solid rgba(250, 248, 245, 0.07);
        }
        .sidebar .sidebar-brand-mark {
            width: 32px; height: 32px; border-radius: 9px; background: var(--brand); color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
            font-family: 'DM Serif Display', Georgia, serif; font-size: 17px; font-weight: 400; flex-shrink: 0;
        }
        .sidebar hr.sidebar-divider { border-top-color: rgba(250, 248, 245, 0.07); margin: 0.65rem 1rem; }
        .sidebar .sidebar-heading { color: #78716C !important; font-size: 10.5px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 0.25rem 1.25rem 0.2rem; }
        .sidebar .nav-item .nav-link { color: #C7C0B6; border-radius: 9px; margin: 2px 12px; font-weight: 500; transition: background 0.12s ease, color 0.12s ease; }
        .sidebar .nav-item .nav-link i { color: #8A8279; transition: color 0.12s ease; }
        .sidebar .nav-item .nav-link:hover { color: #FAF8F5; background: rgba(250, 248, 245, 0.06); }
        .sidebar .nav-item .nav-link:hover i { color: #E7E2D8; }
        .sidebar .nav-item.active > .nav-link {
            background: rgba(37, 99, 235, 0.22);
            color: #FFFFFF;
            font-weight: 600;
            box-shadow: inset 0 0 0 1px rgba(96, 165, 250, 0.28);
        }
        .sidebar .nav-item.active > .nav-link i { color: #93C5FD; }
        .sidebar-badge {
            margin-left: auto;
            background: rgba(59, 130, 246, 0.22);
            color: #93C5FD;
            border: 1px solid rgba(96, 165, 250, 0.3);
            font-size: 11px; font-weight: 700;
            padding: 1px 7px; border-radius: 999px; line-height: 1.4;
        }
        .sidebar .nav-item .collapse-inner {
            background: #1D1A17 !important; border: 1px solid rgba(250, 248, 245, 0.07);
            border-radius: 10px; margin: 4px 12px 6px; padding: 6px !important; box-shadow: none !important;
        }
        .sidebar .nav-item .collapse-inner .collapse-item { color: #D6D0C4; font-size: 12.5px; border-radius: 7px; padding: 7px 12px; margin: 1px 0; }
        .sidebar .nav-item .collapse-inner .collapse-item:hover,
        .sidebar .nav-item .collapse-inner .collapse-item.active { background: rgba(250, 248, 245, 0.08); color: #FFFFFF; font-weight: 600; }
        /* Cards, Headers & Executive KPIs */
        .card, .card.shadow {
            background: var(--card);
            border: 1px solid var(--border) !important;
            border-radius: 16px;
            box-shadow: var(--shadow-card) !important;
        }
        .card-header {
            background: var(--card);
            border-bottom: 1px solid var(--border);
            border-radius: 16px 16px 0 0 !important;
            color: var(--ink);
            font-weight: 700;
            padding: 16px 22px;
        }
        .card-header h5, .card-header h6, .card-header h4 { color: var(--ink) !important; font-weight: 700; font-size: 15.5px; letter-spacing: -0.015em; margin: 0; line-height: 1.4; }
        .card-body { padding: 22px; }
        .border-left-primary, .border-left-info, .border-left-success, .border-left-warning, .border-left-light { border-left: none !important; }

        .kpi-card {
            background: var(--card); border: 1px solid var(--border); border-radius: 16px;
            padding: 22px; height: 100%; display: flex; flex-direction: column; justify-content: space-between;
            box-shadow: var(--shadow-card); transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
        }
        .kpi-card:hover { border-color: var(--border-strong); box-shadow: var(--shadow-hover); transform: translateY(-2px); }
        .kpi-top { display: flex; align-items: flex-start; justify-content: space-between; gap: 12px; }
        .kpi-label { font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 8px; letter-spacing: 0.01em; }
        .kpi-value { font-size: 28px; font-weight: 700; color: var(--ink); line-height: 1.1; letter-spacing: -0.03em; font-variant-numeric: tabular-nums; }
        .kpi-sub { font-size: 12.5px; color: var(--subtle); margin-top: 10px; display: flex; flex-wrap: wrap; align-items: center; gap: 6px; }
        .kpi-icon {
            width: 40px; height: 40px; border-radius: 11px;
            background: var(--brand-soft); border: 1px solid var(--brand-border); color: var(--brand);
            display: inline-flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0;
        }
        .kpi-icon.is-success { background: #ECFDF5; border-color: #BBF7D0; color: #15803D; }
        .kpi-icon.is-warning { background: #FFFBEB; border-color: #FDE68A; color: #B45309; }
        .kpi-icon.is-danger { background: #FEF2F2; border-color: #FECACA; color: #B91C1C; }

        /* Clean Borderless SaaS Tables & DataTables */
        .table { color: var(--ink); margin-bottom: 0; border-collapse: separate; border-spacing: 0; }
        .table-bordered { border: none !important; }
        .table-bordered th, .table-bordered td { border-left: none !important; border-right: none !important; }
        .table thead th, .table tfoot th {
            background: var(--surface);
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-top: 1px solid var(--border) !important;
            border-bottom: 1px solid var(--border) !important;
            padding: 11px 16px;
            vertical-align: middle;
            white-space: nowrap;
        }
        .table thead th:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
        .table thead th:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
        .table td {
            vertical-align: middle !important;
            padding: 13px 16px;
            border-top: none !important;
            border-bottom: 1px solid var(--border) !important;
            font-size: 13.5px;
        }
        .table tbody tr:last-child td { border-bottom: none !important; }
        .table-hover tbody tr:hover { background-color: rgba(243, 239, 234, 0.55); color: var(--ink); }
        .table td img.img-fluid:not(.rounded-circle) {
            border-radius: 8px;
            border: 1px solid var(--border);
            object-fit: cover;
            background: var(--surface);
        }
        img.zoom { transition: transform 0.18s ease !important; }
        img.zoom:hover { transform: scale(1.08) !important; }
        .order-info, .shipping-info {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 20px 22px;
        }
        .order-info h4, .shipping-info h4 {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.07em;
            color: var(--muted);
        }
        div.dataTables_wrapper div.row:first-child { margin-bottom: 14px; align-items: center; }
        div.dataTables_wrapper div.dataTables_length label,
        div.dataTables_wrapper div.dataTables_filter label { font-size: 12.5px; font-weight: 500; color: var(--muted); margin-bottom: 0; }
        div.dataTables_wrapper div.dataTables_filter input {
            border-radius: 8px; border: 1px solid var(--border-strong); background: var(--bg);
            padding: 6px 12px; height: 36px; min-width: 220px; margin-left: 8px; font-size: 13px;
        }
        div.dataTables_wrapper div.dataTables_filter input:focus { background: var(--card); border-color: var(--brand); outline: none; box-shadow: 0 0 0 3px var(--brand-ring); }
        div.dataTables_wrapper div.dataTables_length select {
            border-radius: 8px; border: 1px solid var(--border-strong); background: var(--bg);
            padding: 4px 10px; height: 34px; margin: 0 6px;
        }
        div.dataTables_wrapper div.dataTables_info { font-size: 12.5px; color: var(--subtle); padding-top: 12px; }

        /* Semantic Pill Badges */
        .badge { font-weight: 600; font-size: 11.5px; padding: 4px 10px; border-radius: 999px; letter-spacing: 0.01em; text-transform: capitalize; }
        .badge-primary { background: var(--brand-soft); color: var(--brand); border: 1px solid var(--brand-border); }
        .badge-success { background: #ECFDF5; color: #15803D; border: 1px solid #BBF7D0; }
        .badge-warning { background: #FFFBEB; color: #B45309; border: 1px solid #FDE68A; }
        .badge-danger { background: #FEF2F2; color: #B91C1C; border: 1px solid #FECACA; }
        .badge-counter { padding: 0.25em 0.45em !important; font-size: 10px !important; background: #DC2626 !important; color: #fff !important; border: none !important; }

        /* Cohesive Buttons & Action Icons */
        .btn { border-radius: 9px; font-weight: 600; font-size: 13.5px; padding: 8px 16px; transition: all 0.15s ease; box-shadow: none !important; }
        .btn-sm { padding: 6px 12px; font-size: 12.5px; border-radius: 8px; }
        .btn-primary, form .btn-success[type="submit"] { background: var(--brand) !important; border-color: var(--brand) !important; color: #fff !important; }
        .btn-primary:hover, .btn-primary:focus, form .btn-success[type="submit"]:hover { background: var(--brand-hover) !important; border-color: var(--brand-hover) !important; color: #fff !important; }
        .btn-success { background: #15803D; border-color: #15803D; color: #fff; }
        form .btn-warning[type="reset"] { background: var(--surface) !important; border: 1px solid var(--border-strong) !important; color: var(--ink) !important; }
        form .btn-warning[type="reset"]:hover { background: var(--surface-alt) !important; }
        .btn-outline-neutral { background: var(--card); border: 1px solid var(--border-strong); color: var(--ink); }
        .btn-outline-neutral:hover { background: var(--surface); color: var(--ink); border-color: var(--ink); }
        td form { display: inline-block; margin: 0; }
        .btn[style*="border-radius:50%"], .action-icon-btn {
            border-radius: 8px !important; width: 32px !important; height: 32px !important;
            padding: 0 !important; display: inline-flex !important; align-items: center; justify-content: center;
            float: none !important; vertical-align: middle;
        }
        td .btn-primary[style*="border-radius:50%"] {
            background: var(--brand-soft) !important; border: 1px solid var(--brand-border) !important; color: var(--brand) !important;
        }
        td .btn-primary[style*="border-radius:50%"]:hover {
            background: var(--brand) !important; border-color: var(--brand) !important; color: #fff !important;
        }
        td .btn-warning[style*="border-radius:50%"], .action-icon-btn.is-view {
            background: var(--surface) !important; border: 1px solid var(--border-strong) !important; color: var(--ink) !important;
        }
        td .btn-warning[style*="border-radius:50%"]:hover, .action-icon-btn.is-view:hover {
            background: var(--brand-soft) !important; border-color: var(--brand-border) !important; color: var(--brand) !important;
        }
        td .btn-danger[style*="border-radius:50%"] {
            background: #FEF2F2 !important; border: 1px solid #FECACA !important; color: #B91C1C !important;
        }
        td .btn-danger[style*="border-radius:50%"]:hover {
            background: #DC2626 !important; border-color: #DC2626 !important; color: #fff !important;
        }

        /* Forms, Summernote & Selectpicker */
        .form-control { border-radius: 9px; border-color: var(--border-strong); color: var(--ink); background: var(--card); font-size: 14px; min-height: 42px; padding: 8px 13px; }
        .form-control-sm { min-height: 34px; padding: 4px 10px; font-size: 13px; border-radius: 7px; }
        .form-control:focus { border-color: var(--brand); box-shadow: 0 0 0 3px var(--brand-ring); color: var(--ink); }
        .form-control:disabled, .form-control[readonly] { background: var(--surface); color: var(--muted); }
        .input-group-btn .btn, .input-group-prepend .btn { min-height: 42px; display: inline-flex; align-items: center; border-radius: 9px 0 0 9px; }
        .note-editor.note-frame { border: 1px solid var(--border-strong) !important; border-radius: 10px !important; overflow: hidden; box-shadow: none !important; }
        .note-editor.note-frame .note-toolbar { background: var(--surface) !important; border-bottom: 1px solid var(--border) !important; padding: 6px 10px !important; }
        .note-editor.note-frame .note-statusbar { background: var(--surface) !important; border-top: 1px solid var(--border) !important; }
        .bootstrap-select > .dropdown-toggle { background: var(--card) !important; border: 1px solid var(--border-strong) !important; border-radius: 9px !important; min-height: 42px; color: var(--ink) !important; }
        label, .col-form-label { font-weight: 600; font-size: 13px; color: var(--ink); margin-bottom: 6px; }
        .dropdown-menu { border: 1px solid var(--border); border-radius: 12px; box-shadow: 0 12px 28px rgba(28, 25, 23, 0.10) !important; padding: 6px; }
        .dropdown-item { border-radius: 7px; padding: 7px 12px; font-size: 13px; font-weight: 500; }
        .dropdown-item:hover { background: var(--surface); }
        .topbar .dropdown-list { padding: 0; overflow: hidden; }
        .topbar .dropdown-list .dropdown-header { background: var(--ink) !important; border-color: var(--ink) !important; padding: 11px 16px; font-size: 11px; letter-spacing: 0.06em; }
        .pagination .page-link { color: var(--ink); border-color: var(--border); background: var(--card); border-radius: 8px; margin: 0 2px; font-size: 13px; font-weight: 600; }
        .pagination .page-item.active .page-link { background: var(--brand); border-color: var(--brand); color: #fff; }
        .alert { border-radius: 12px; font-size: 13.5px; font-weight: 500; }
        .alert-success { background: #ECFDF5; border-color: #BBF7D0; color: #166534; }
        .alert-danger { background: #FEF2F2; border-color: #FECACA; color: #991B1B; }

        /* Profile Card, Avatars & Order Stepper */
        .avatar-initials {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--brand-soft); border: 1px solid var(--brand-border); color: var(--brand);
            font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .portal-profile-card {
            background: var(--surface); border: 1px solid var(--border); border-radius: 14px;
            padding: 28px 20px; text-align: center;
        }
        .portal-profile-avatar {
            width: 88px; height: 88px; border-radius: 50%; object-fit: cover;
            border: 3px solid var(--card); box-shadow: 0 4px 12px rgba(28, 25, 23, 0.08); margin-bottom: 14px;
        }
        .portal-order-stepper {
            display: flex; align-items: flex-start; justify-content: space-between; gap: 8px;
            background: var(--surface); border: 1px solid var(--border); border-radius: 12px; padding: 18px 24px;
        }
        .portal-step { display: flex; flex-direction: column; align-items: center; text-align: center; min-width: 90px; }
        .portal-step-dot {
            width: 28px; height: 28px; border-radius: 50%; background: var(--card); border: 2px solid var(--border-strong);
            color: var(--subtle); font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 5px;
        }
        .portal-step strong { font-size: 12.5px; color: var(--muted); }
        .portal-step small { font-size: 11px; color: var(--subtle); }
        .portal-step.is-active .portal-step-dot { background: var(--brand); border-color: var(--brand); color: #fff; }
        .portal-step.is-active strong { color: var(--ink); }
        .portal-step-bar { flex: 1; height: 2px; background: var(--border-strong); margin-top: 13px; }
        .portal-step-bar.is-active { background: var(--brand); }

        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid var(--brand); outline-offset: 2px;
        }
    </style>
</head>