<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name') . ' | Account')</title>

    <link href="{{asset('backend/vendor/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:400,600,700&display=swap" rel="stylesheet">
    <link href="{{asset('backend/css/sb-admin-2.min.css')}}" rel="stylesheet">
    <style>
        body { background: #f8fafc; color: #0f172a; }
        #content-wrapper { background: #f8fafc !important; }
        .topbar { border-bottom: 1px solid #e2e8f0; box-shadow: none !important; }
        .sidebar.bg-slate-900 { background: #0f172a; }
        .sidebar.bg-slate-900 .sidebar-brand { letter-spacing: -0.02em; }
        .sidebar.bg-slate-900 .nav-item .nav-link { color: #cbd5e1; border-radius: 8px; }
        .sidebar.bg-slate-900 .nav-item .nav-link:hover { color: #ffffff; background: rgba(255,255,255,0.06); }
        .sidebar.bg-slate-900 .nav-item.active .nav-link { background: rgba(20,184,166,0.16); color: #ffffff; border-left: 3px solid #14b8a6; border-radius: 0 8px 8px 0; }
        .card { border: 1px solid #e2e8f0; border-radius: 10px; box-shadow: 0 1px 2px rgba(15,23,42,0.04) !important; }
        .card-header { background: #ffffff; border-bottom: 1px solid #e2e8f0; border-radius: 10px 10px 0 0 !important; }
        .table thead th { background: #f8fafc; color: #475569; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.04em; border-bottom: 1px solid #e2e8f0; }
        .btn-primary { background: #0f172a; border-color: #0f172a; }
        .btn-primary:hover { background: #1e293b; border-color: #1e293b; }
        .btn-success { background: #0f766e; border-color: #0f766e; }
        .btn-success:hover { background: #115e59; border-color: #115e59; }
        .form-control { border-radius: 8px; border-color: #cbd5e1; }
        .form-control:focus { border-color: #0f766e; box-shadow: 0 0 0 3px rgba(15,118,110,0.12); }
        a:focus-visible, button:focus-visible, input:focus-visible, select:focus-visible, textarea:focus-visible {
            outline: 2px solid #0f766e; outline-offset: 2px;
        }
    </style>
    @stack('styles')
</head>