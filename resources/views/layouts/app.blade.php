<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name')) — ClinicMS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700;14..32,800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --primary-light: #a5b4fc;
            --primary-bg: #eef2ff;
            --primary-subtle: #f8f9ff;
            --secondary: #64748b;
            --success: #10b981;
            --success-bg: #ecfdf5;
            --warning: #f59e0b;
            --warning-bg: #fffbeb;
            --danger: #ef4444;
            --danger-bg: #fef2f2;
            --info: #3b82f6;
            --info-bg: #eff6ff;
            --dark: #0f172a;
            --darker: #020617;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --sidebar-width: 270px;
            --sidebar-bg: linear-gradient(180deg, #0f172a 0%, #020617 100%);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --radius-2xl: 24px;
            --shadow-card: 0 1px 3px rgba(0,0,0,0.04), 0 1px 2px rgba(0,0,0,0.03);
            --shadow-card-hover: 0 10px 25px -5px rgba(0,0,0,0.08), 0 4px 10px -5px rgba(0,0,0,0.04);
            --shadow-dropdown: 0 10px 30px -10px rgba(0,0,0,0.15), 0 2px 8px rgba(0,0,0,0.05);
            --shadow-sidebar: 2px 0 20px rgba(0,0,0,0.15);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
            --font: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            --bg-primary: #ffffff;
            --bg-secondary: #f8fafc;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --card-bg: #ffffff;
        }

        [data-theme="dark"] {
            --primary: #818cf8;
            --primary-dark: #6366f1;
            --primary-light: #a5b4fc;
            --primary-bg: #1e1b4b;
            --primary-subtle: #131136;
            --secondary: #94a3b8;
            --success: #34d399;
            --success-bg: #064e3b;
            --warning: #fbbf24;
            --warning-bg: #451a03;
            --danger: #f87171;
            --danger-bg: #450a0a;
            --info: #60a5fa;
            --info-bg: #1e3a5f;
            --dark: #f8fafc;
            --darker: #ffffff;
            --gray-50: #1e293b;
            --gray-100: #1a2332;
            --gray-200: #2d3748;
            --gray-300: #4a5568;
            --gray-400: #94a3b8;
            --gray-500: #a0aec0;
            --gray-600: #cbd5e1;
            --gray-700: #e2e8f0;
            --gray-800: #f1f5f9;
            --gray-900: #f8fafc;
            --sidebar-bg: linear-gradient(180deg, #0f172a 0%, #020617 100%);
            --shadow-card: 0 1px 3px rgba(0,0,0,0.2), 0 1px 2px rgba(0,0,0,0.3);
            --shadow-card-hover: 0 10px 25px -5px rgba(0,0,0,0.3), 0 4px 10px -5px rgba(0,0,0,0.2);
            --shadow-dropdown: 0 10px 30px -10px rgba(0,0,0,0.4);
            --bg-primary: #0f172a;
            --bg-secondary: #1a2332;
            --text-primary: #f1f5f9;
            --text-secondary: #94a3b8;
            --border-color: #2d3748;
            --card-bg: #1e293b;
        }

        body { background: var(--bg-primary); color: var(--text-primary); }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--gray-300); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--gray-400); }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font);
            background: var(--gray-100);
            color: var(--gray-700);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        a { text-decoration: none; color: var(--primary); transition: var(--transition); }
        a:hover { color: var(--primary-dark); }

        /* ==============================
           SIDEBAR
           ============================== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            z-index: 1040;
            transition: transform 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            overflow-y: auto;
            overflow-x: hidden;
            box-shadow: var(--shadow-sidebar);
            display: flex;
            flex-direction: column;
        }
        .sidebar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); }
        .sidebar-brand {
            padding: 1.35rem 1.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .sidebar-brand .brand-icon {
            width: 38px;
            height: 38px;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            color: #fff;
            flex-shrink: 0;
        }
        .sidebar-brand h3 {
            color: #fff;
            font-weight: 700;
            font-size: 1.2rem;
            letter-spacing: -0.03em;
            margin: 0;
            line-height: 1.2;
        }
        .sidebar-brand h3 span { color: var(--primary-light); }

        .sidebar-nav { padding: 1rem 0.75rem; flex: 1; }
        .sidebar-section {
            color: rgba(255,255,255,0.25);
            font-size: 0.6rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            padding: 1.25rem 0.75rem 0.4rem;
            font-weight: 600;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.55);
            padding: 0.6rem 0.85rem;
            font-size: 0.82rem;
            font-weight: 500;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            position: relative;
            margin: 1px 0;
        }
        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
            font-size: 0.9rem;
            flex-shrink: 0;
        }
        .sidebar .nav-link:hover {
            color: #fff;
            background: rgba(255,255,255,0.06);
        }
        .sidebar .nav-link.active {
            color: #fff;
            background: rgba(99,102,241,0.18);
            box-shadow: inset 3px 0 0 var(--primary);
        }
        .sidebar .nav-link .badge-nav {
            margin-left: auto;
            background: var(--danger);
            color: #fff;
            font-size: 0.6rem;
            padding: 0.1rem 0.45rem;
            border-radius: 10px;
            font-weight: 600;
            min-width: 18px;
            text-align: center;
        }
        .sidebar-footer {
            padding: 0.75rem;
            border-top: 1px solid rgba(255,255,255,0.06);
            flex-shrink: 0;
        }
        .sidebar-footer .nav-link {
            color: rgba(255,255,255,0.6);
            padding: 0.6rem 0.85rem;
            font-size: 0.82rem;
            font-weight: 500;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            background: none;
            border: none;
            cursor: pointer;
            width: 100%;
            text-align: left;
        }
        .sidebar-footer .nav-link:hover { color: #fff; background: rgba(255,255,255,0.06); }

        /* ==============================
           MAIN CONTENT
           ============================== */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }

        .navbar-top {
            background: rgba(255,255,255,0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--gray-200);
            padding: 0.7rem 1.75rem;
            position: sticky;
            top: 0;
            z-index: 1030;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-shrink: 0;
        }
        .navbar-top .page-title-area h5 {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--gray-900);
            margin: 0;
            letter-spacing: -0.02em;
        }
        .navbar-top .page-title-area small {
            color: var(--gray-400);
            font-size: 0.75rem;
            font-weight: 500;
        }

        .sidebar-toggle-btn {
            display: none;
            background: var(--gray-100);
            border: none;
            color: var(--gray-600);
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            font-size: 1rem;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
        }
        .sidebar-toggle-btn:hover { background: var(--gray-200); color: var(--gray-800); }

        .navbar-actions { display: flex; align-items: center; gap: 0.5rem; }
        .nav-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: var(--radius-sm);
            border: none;
            background: transparent;
            color: var(--gray-500);
            font-size: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            position: relative;
        }
        .nav-icon-btn:hover { background: var(--gray-100); color: var(--gray-700); }
        .nav-icon-btn .notif-dot {
            position: absolute;
            top: 4px;
            right: 4px;
            min-width: 18px;
            height: 18px;
            background: var(--danger);
            border-radius: 9px;
            border: 2px solid #fff;
            font-size: 0.5rem;
            font-weight: 700;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 3px;
            line-height: 1;
        }

        .user-dropdown-btn {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: transparent;
            border: none;
            padding: 0.3rem 0.5rem;
            border-radius: var(--radius-sm);
            transition: var(--transition);
            cursor: pointer;
        }
        .user-dropdown-btn:hover { background: var(--gray-100); }
        .user-dropdown-btn .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), #818cf8);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.75rem;
            flex-shrink: 0;
        }
        .user-dropdown-btn .user-info { text-align: left; }
        .user-dropdown-btn .user-info .name {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--gray-800);
            line-height: 1.2;
        }
        .user-dropdown-btn .user-info .role {
            font-size: 0.65rem;
            color: var(--gray-400);
            font-weight: 500;
        }

        .content-wrapper {
            padding: 1.75rem;
            flex: 1;
        }

        /* ==============================
           PAGE HEADER
           ============================== */
        .page-header {
            margin-bottom: 1.75rem;
        }
        .page-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-900);
            letter-spacing: -0.03em;
            margin: 0 0 0.25rem;
        }
        .page-header p {
            color: var(--gray-400);
            margin: 0;
            font-size: 0.88rem;
        }

        /* ==============================
           HERO WELCOME
           ============================== */
        .welcome-hero {
            background: linear-gradient(135deg, var(--primary) 0%, #818cf8 50%, #a78bfa 100%);
            border-radius: var(--radius-xl);
            padding: 2rem 2.25rem;
            color: #fff;
            position: relative;
            overflow: hidden;
            margin-bottom: 1.75rem;
        }
        .welcome-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,0.05);
        }
        .welcome-hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            right: 10%;
            width: 250px;
            height: 250px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }
        .welcome-hero h2 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            position: relative;
            z-index: 1;
        }
        .welcome-hero p {
            opacity: 0.85;
            font-size: 0.92rem;
            margin: 0.3rem 0 0;
            position: relative;
            z-index: 1;
        }
        .welcome-hero .hero-date {
            font-size: 0.8rem;
            opacity: 0.65;
            margin-top: 0.25rem;
            position: relative;
            z-index: 1;
        }

        .welcome-hero-doctor {
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 50%, #2dd4bf 100%);
        }
        .welcome-hero-patient {
            background: linear-gradient(135deg, #0369a1 0%, #0ea5e9 50%, #38bdf8 100%);
        }

        /* ==============================
           STAT CARDS
           ============================== */
        .stat-card {
            background: #fff;
            border-radius: var(--radius-lg);
            padding: 1.35rem 1.5rem;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-card);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-card-hover);
            border-color: transparent;
        }
        .stat-card .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .stat-card .stat-label {
            font-size: 0.78rem;
            color: var(--gray-400);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .stat-card .stat-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--gray-900);
            letter-spacing: -0.03em;
            line-height: 1.2;
        }
        .stat-card .stat-change {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 0.15rem 0.5rem;
            border-radius: 20px;
            display: inline-block;
        }
        .stat-card .stat-change.up { background: var(--success-bg); color: var(--success); }
        .stat-card .stat-change.down { background: var(--danger-bg); color: var(--danger); }
        .stat-card .stat-footer {
            font-size: 0.72rem;
            color: var(--gray-400);
            margin-top: 0.3rem;
        }

        /* ==============================
           CARDS
           ============================== */
        .card-custom {
            background: #fff;
            border-radius: var(--radius-lg);
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-card);
            transition: var(--transition);
            overflow: hidden;
        }
        .card-custom:hover {
            box-shadow: var(--shadow-card-hover);
        }
        .card-custom .card-header-custom {
            padding: 1.1rem 1.35rem;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: transparent;
        }
        .card-custom .card-header-custom .card-title {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .card-custom .card-header-custom .card-title i {
            color: var(--primary);
            font-size: 0.85rem;
        }
        .card-custom .card-body-custom {
            padding: 1.35rem;
        }

        .card-glass {
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-card);
        }

        /* ==============================
           BUTTONS
           ============================== */
        .btn-premium {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            padding: 0.55rem 1.1rem;
            font-size: 0.82rem;
            font-weight: 600;
            border-radius: var(--radius-sm);
            border: none;
            transition: var(--transition);
            cursor: pointer;
            white-space: nowrap;
            font-family: var(--font);
        }
        .btn-premium:active { transform: scale(0.97); }

        .btn-primary-premium {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff;
            box-shadow: 0 4px 12px rgba(99,102,241,0.3);
        }
        .btn-primary-premium:hover {
            background: linear-gradient(135deg, var(--primary-dark), #4338ca);
            color: #fff;
            box-shadow: 0 6px 20px rgba(99,102,241,0.4);
            transform: translateY(-1px);
        }
        .btn-primary-premium:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }

        .btn-outline-premium {
            background: transparent;
            color: var(--gray-600);
            border: 1.5px solid var(--gray-300);
        }
        .btn-outline-premium:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-bg);
        }

        .btn-ghost {
            background: transparent;
            color: var(--gray-500);
            border: none;
        }
        .btn-ghost:hover { background: var(--gray-100); color: var(--gray-700); }

        .btn-success-premium {
            background: linear-gradient(135deg, #10b981, #059669);
            color: #fff;
            box-shadow: 0 4px 12px rgba(16,185,129,0.3);
        }
        .btn-success-premium:hover { color: #fff; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(16,185,129,0.4); }

        .btn-danger-premium {
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: #fff;
            box-shadow: 0 4px 12px rgba(239,68,68,0.3);
        }
        .btn-danger-premium:hover { color: #fff; transform: translateY(-1px); }

        .btn-warning-premium {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #fff;
        }
        .btn-warning-premium:hover { color: #fff; transform: translateY(-1px); }

        .btn-sm-premium { padding: 0.35rem 0.75rem; font-size: 0.75rem; }
        .btn-lg-premium { padding: 0.7rem 1.5rem; font-size: 0.92rem; }

        /* ==============================
           BADGES
           ============================== */
        .badge-premium {
            padding: 0.25rem 0.7rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            letter-spacing: 0.01em;
        }
        .badge-pending { background: var(--warning-bg); color: #b45309; }
        .badge-confirmed { background: var(--primary-bg); color: var(--primary-dark); }
        .badge-completed { background: var(--success-bg); color: #065f46; }
        .badge-cancelled { background: var(--danger-bg); color: #b91c1c; }
        .badge-paid { background: var(--success-bg); color: #065f46; }
        .badge-unpaid { background: var(--danger-bg); color: #b91c1c; }
        .badge-partial { background: var(--warning-bg); color: #b45309; }
        .badge-active { background: var(--success-bg); color: #065f46; }
        .badge-inactive { background: var(--gray-100); color: var(--gray-500); }

        /* ==============================
           TABLES
           ============================== */
        .table-premium {
            font-size: 0.82rem;
            margin: 0;
        }
        .table-premium thead th {
            background: var(--gray-50);
            color: var(--gray-500);
            font-weight: 600;
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--gray-200);
            padding: 0.75rem 1rem;
        }
        .table-premium td {
            padding: 0.7rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-100);
            color: var(--gray-600);
        }
        .table-premium tbody tr {
            transition: var(--transition);
        }
        .table-premium tbody tr:hover {
            background: var(--gray-50);
        }
        .table-premium .table-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.7rem;
            color: #fff;
            flex-shrink: 0;
        }
        .table-responsive { border-radius: var(--radius-sm); overflow: hidden; }

        /* ==============================
           FORMS
           ============================== */
        .form-premium {
            border-radius: var(--radius-sm);
            border: 1.5px solid var(--gray-200);
            padding: 0.55rem 0.85rem;
            font-size: 0.85rem;
            font-family: var(--font);
            transition: var(--transition);
            color: var(--gray-700);
            background: #fff;
            width: 100%;
        }
        .form-premium:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
            outline: none;
        }
        .form-premium::placeholder { color: var(--gray-400); }
        .form-premium.error { border-color: var(--danger); box-shadow: 0 0 0 3px rgba(239,68,68,0.12); }
        .form-label-premium {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--gray-600);
            margin-bottom: 0.35rem;
        }
        .form-help {
            font-size: 0.7rem;
            color: var(--gray-400);
            margin-top: 0.25rem;
        }
        .input-group-premium {
            position: relative;
        }
        .input-group-premium .input-icon {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 0.85rem;
            pointer-events: none;
        }
        .input-group-premium .form-premium { padding-left: 2.25rem; }

        /* ==============================
           PAGINATION
           ============================== */
        .pagination-premium { margin: 0; gap: 2px; }
        .pagination-premium .page-link {
            border-radius: var(--radius-sm) !important;
            border: 1px solid var(--gray-200);
            color: var(--gray-600);
            font-size: 0.8rem;
            padding: 0.35rem 0.7rem;
            transition: var(--transition);
            background: #fff;
            margin: 0 1px;
        }
        .pagination-premium .page-link:hover {
            border-color: var(--primary);
            color: var(--primary);
            background: var(--primary-bg);
        }
        .pagination-premium .page-item.active .page-link {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }
        .pagination-premium .page-item.disabled .page-link { background: transparent; border-color: var(--gray-100); color: var(--gray-300); }

        /* ==============================
           EMPTY STATE
           ============================== */
        .empty-state {
            padding: 3rem 2rem;
            text-align: center;
            color: var(--gray-400);
        }
        .empty-state .empty-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            opacity: 0.4;
        }
        .empty-state h6 {
            color: var(--gray-500);
            font-weight: 600;
        }
        .empty-state p {
            font-size: 0.82rem;
            max-width: 300px;
            margin: 0.3rem auto 1rem;
        }

        /* ==============================
           SKELETON LOADING
           ============================== */
        .skeleton {
            background: linear-gradient(90deg, var(--gray-100) 25%, var(--gray-200) 50%, var(--gray-100) 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s ease-in-out infinite;
            border-radius: var(--radius-sm);
        }
        .skeleton-text { height: 14px; width: 80%; margin-bottom: 0.5rem; }
        .skeleton-text-sm { height: 10px; width: 60%; }
        .skeleton-circle { width: 40px; height: 40px; border-radius: 50%; }
        .skeleton-card { height: 100px; border-radius: var(--radius-lg); }
        @keyframes shimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }

        /* ==============================
           QUICK ACTIONS
           ============================== */
        .quick-action-card {
            background: #fff;
            border: 1px solid var(--gray-200);
            border-radius: var(--radius-md);
            padding: 1.1rem;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
        }
        .quick-action-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-card-hover);
            border-color: transparent;
        }
        .quick-action-card .qa-icon {
            width: 44px;
            height: 44px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin: 0 auto 0.6rem;
        }
        .quick-action-card .qa-title {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--gray-700);
        }
        .quick-action-card .qa-desc {
            font-size: 0.68rem;
            color: var(--gray-400);
            margin-top: 0.15rem;
        }

        /* ==============================
           DROPDOWN
           ============================== */
        .dropdown-premium {
            border-radius: var(--radius-md);
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-dropdown);
            padding: 0.4rem;
            border: none;
        }
        .dropdown-premium .dropdown-item {
            border-radius: var(--radius-sm);
            padding: 0.5rem 0.8rem;
            font-size: 0.82rem;
            color: var(--gray-600);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
        }
        .dropdown-premium .dropdown-item i { width: 16px; text-align: center; color: var(--gray-400); }
        .dropdown-premium .dropdown-item:hover { background: var(--gray-50); color: var(--gray-800); }
        .dropdown-premium .dropdown-divider { margin: 0.3rem 0; border-color: var(--gray-100); }
        .dropdown-premium .dropdown-header {
            font-size: 0.65rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: var(--gray-400);
            padding: 0.4rem 0.8rem 0.2rem;
            font-weight: 600;
        }

        /* ==============================
           AVATAR
           ============================== */
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.82rem;
            color: #fff;
            flex-shrink: 0;
        }
        .avatar-sm { width: 32px; height: 32px; font-size: 0.68rem; }
        .avatar-lg { width: 56px; height: 56px; font-size: 1.1rem; }
        .avatar-xl { width: 72px; height: 72px; font-size: 1.4rem; }

        /* ==============================
           NOTIFICATIONS
           ============================== */
        .notif-item {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid var(--gray-100);
            transition: var(--transition);
            display: flex;
            gap: 0.75rem;
            align-items: flex-start;
        }
        .notif-item:hover { background: var(--gray-50); }
        .notif-item:last-child { border-bottom: none; }
        .notif-item .notif-icon {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            flex-shrink: 0;
        }
        .notif-item .notif-text { font-size: 0.8rem; color: var(--gray-600); }
        .notif-item .notif-text strong { color: var(--gray-800); }
        .notif-item .notif-time { font-size: 0.65rem; color: var(--gray-400); margin-top: 0.15rem; }

        /* ==============================
           ALERTS
           ============================== */
        .alert-premium {
            border-radius: var(--radius-md);
            border: none;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.85rem;
        }
        .alert-premium.alert-success { background: var(--success-bg); color: #065f46; }
        .alert-premium.alert-danger { background: var(--danger-bg); color: #b91c1c; }
        .alert-premium.alert-warning { background: var(--warning-bg); color: #b45309; }
        .alert-premium.alert-info { background: var(--info-bg); color: #1e40af; }

        /* ==============================
           NOTIFICATION PANEL
           ============================== */
        .notif-panel {
            position: fixed;
            top: 0;
            right: -400px;
            width: 380px;
            height: 100vh;
            background: #fff;
            z-index: 1050;
            box-shadow: -5px 0 30px rgba(0,0,0,0.1);
            transition: right 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
        }
        .notif-panel.open { right: 0; }
        .notif-panel-header {
            padding: 1.1rem 1.35rem;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .notif-panel-header h6 { font-weight: 700; color: var(--gray-900); margin: 0; font-size: 0.95rem; }
        .notif-panel-body { flex: 1; overflow-y: auto; }
        .notif-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.3);
            z-index: 1049;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.35s ease;
        }
        .notif-overlay.show { opacity: 1; pointer-events: auto; }

        /* ==============================
           TOAST CONTAINER
           ============================== */
        .toast-container-custom {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1060;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            pointer-events: none;
        }
        .toast-custom {
            pointer-events: auto;
            padding: 0.85rem 1.1rem;
            border-radius: var(--radius-md);
            color: #fff;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
            animation: slideInRight 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            max-width: 380px;
        }
        .toast-custom.toast-success { background: #065f46; }
        .toast-custom.toast-error { background: #b91c1c; }
        .toast-custom.toast-warning { background: #b45309; }
        .toast-custom.toast-info { background: #1e40af; }
        @keyframes slideInRight {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(120%); opacity: 0; }
        }

        /* ==============================
           TIMELINE
           ============================== */
        .timeline { position: relative; padding-left: 2rem; }
        .timeline::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--gray-200);
        }
        .timeline-item { position: relative; padding-bottom: 1.5rem; }
        .timeline-item:last-child { padding-bottom: 0; }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -2rem;
            top: 4px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 2px solid var(--primary);
            background: #fff;
        }
        .timeline-item .timeline-time { font-size: 0.68rem; color: var(--gray-400); font-weight: 500; }
        .timeline-item .timeline-title { font-size: 0.85rem; font-weight: 600; color: var(--gray-700); }
        .timeline-item .timeline-desc { font-size: 0.78rem; color: var(--gray-400); }

        /* ==============================
           MISC
           ============================== */
        .text-gradient { background: linear-gradient(135deg, var(--primary), #818cf8); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .bg-soft-primary { background: var(--primary-bg); }
        .bg-soft-success { background: var(--success-bg); }
        .bg-soft-warning { background: var(--warning-bg); }
        .bg-soft-danger { background: var(--danger-bg); }
        .bg-soft-info { background: var(--info-bg); }

        .hover-lift { transition: var(--transition); }
        .hover-lift:hover { transform: translateY(-2px); box-shadow: var(--shadow-card-hover); }

        .divider { border: none; border-top: 1px solid var(--gray-200); margin: 1rem 0; }

        .fade-in { animation: fadeIn 0.4s ease both; }
        .fade-in-up { animation: fadeInUp 0.4s ease both; }
        .fade-in-down { animation: fadeInDown 0.4s ease both; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fadeInDown { from { opacity: 0; transform: translateY(-12px); } to { opacity: 1; transform: translateY(0); } }

        .counter-value { display: inline-block; }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            display: inline-block;
            margin-right: 0.35rem;
        }
        .status-dot.green { background: var(--success); }
        .status-dot.yellow { background: var(--warning); }
        .status-dot.blue { background: var(--primary); }
        .status-dot.red { background: var(--danger); }
        .status-dot.gray { background: var(--gray-300); }

        /* ==============================
           BACKWARD COMPATIBILITY
           ============================== */
        .badge-status { padding: 0.25rem 0.7rem; border-radius: 20px; font-size: 0.7rem; font-weight: 600; display: inline-flex; align-items: center; gap: 0.3rem; letter-spacing: 0.01em; }
        .status-pending { background: var(--warning-bg); color: #b45309; }
        .status-confirmed { background: var(--primary-bg); color: var(--primary-dark); }
        .status-completed { background: var(--success-bg); color: #065f46; }
        .status-cancelled { background: var(--danger-bg); color: #b91c1c; }
        .status-paid { background: var(--success-bg); color: #065f46; }
        .status-unpaid { background: var(--danger-bg); color: #b91c1c; }
        .status-partial { background: var(--warning-bg); color: #b45309; }
        .status-active { background: var(--success-bg); color: #065f46; }
        .status-inactive { background: var(--gray-100); color: var(--gray-500); }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff; border: none; padding: 0.55rem 1.1rem; border-radius: var(--radius-sm);
            font-weight: 600; font-size: 0.82rem; transition: var(--transition);
            display: inline-flex; align-items: center; gap: 0.4rem;
            box-shadow: 0 4px 12px rgba(99,102,241,0.3);
        }
        .btn-primary-custom:hover { background: linear-gradient(135deg, var(--primary-dark), #4338ca); color: #fff; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(99,102,241,0.4); }
        .btn-primary-custom:disabled { opacity: 0.5; cursor: not-allowed; transform: none; box-shadow: none; }
        .btn-primary-custom.btn-sm { padding: 0.35rem 0.75rem; font-size: 0.75rem; }

        .btn-soft-info { background: var(--info-bg); color: #1e40af; border: none; font-weight: 500; border-radius: var(--radius-sm); transition: var(--transition); display: inline-flex; align-items: center; gap: 0.3rem; }
        .btn-soft-info:hover { background: #bae6fd; color: #075985; }
        .btn-soft-primary { background: var(--primary-bg); color: var(--primary-dark); border: none; font-weight: 500; border-radius: var(--radius-sm); transition: var(--transition); display: inline-flex; align-items: center; gap: 0.3rem; }
        .btn-soft-primary:hover { background: #e0e7ff; color: #3730a3; }
        .btn-soft-success { background: var(--success-bg); color: #065f46; border: none; font-weight: 500; border-radius: var(--radius-sm); transition: var(--transition); display: inline-flex; align-items: center; gap: 0.3rem; }
        .btn-soft-success:hover { background: #bbf7d0; color: #166534; }
        .btn-soft-danger { background: var(--danger-bg); color: #b91c1c; border: none; font-weight: 500; border-radius: var(--radius-sm); transition: var(--transition); display: inline-flex; align-items: center; gap: 0.3rem; }
        .btn-soft-danger:hover { background: #fecaca; color: #991b1b; }
        .btn-soft-warning { background: var(--warning-bg); color: #b45309; border: none; font-weight: 500; border-radius: var(--radius-sm); transition: var(--transition); display: inline-flex; align-items: center; gap: 0.3rem; }
        .btn-soft-warning:hover { background: #fde68a; color: #92400e; }
        .btn-outline-custom { background: transparent; color: var(--primary); border: 2px solid var(--primary); padding: 0.5rem 1rem; border-radius: var(--radius-sm); font-weight: 600; font-size: 0.875rem; transition: var(--transition); display: inline-flex; align-items: center; gap: 0.4rem; }
        .btn-outline-custom:hover { background: var(--primary); color: #fff; transform: translateY(-1px); }
        .btn-light { background: var(--gray-100); border: 1px solid var(--gray-200); color: var(--gray-600); border-radius: var(--radius-sm); font-weight: 500; transition: var(--transition); display: inline-flex; align-items: center; gap: 0.3rem; }
        .btn-light:hover { background: var(--gray-200); border-color: var(--gray-300); color: var(--gray-700); }

        .btn-sm { padding: 0.35rem 0.7rem; font-size: 0.75rem; line-height: 1.4; }
        .btn-sm i { font-size: 0.75rem; }

        .table-custom { font-size: 0.82rem; }
        .table-custom thead th { background: var(--gray-50); color: var(--gray-500); font-weight: 600; font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.04em; border-bottom: 1px solid var(--gray-200); padding: 0.75rem 1rem; }
        .table-custom td { padding: 0.7rem 1rem; vertical-align: middle; border-bottom: 1px solid var(--gray-100); color: var(--gray-600); }
        .table-custom tbody tr { transition: var(--transition); }
        .table-custom tbody tr:hover { background: var(--gray-50); }
        .table-custom tfoot td { padding: 0.7rem 1rem; border-bottom: none; }

        .form-control, .form-select {
            border-radius: var(--radius-sm); border: 1.5px solid var(--gray-200);
            padding: 0.55rem 0.85rem; font-size: 0.85rem; font-family: var(--font);
            transition: var(--transition); color: var(--gray-700); background: #fff;
        }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(99,102,241,0.12); outline: none; }
        .form-control::placeholder { color: var(--gray-400); }
        .form-select { cursor: pointer; }
        .form-label { font-size: 0.78rem; font-weight: 600; color: var(--gray-600); margin-bottom: 0.35rem; }
        .form-check-label { font-size: 0.85rem; color: var(--gray-600); }
        .form-check-input:checked { background-color: var(--primary); border-color: var(--primary); }

        .avatar-circle { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 0.875rem; color: #fff; flex-shrink: 0; }
        .avatar-sm { width: 32px; height: 32px; font-size: 0.75rem; }
        .avatar-lg { width: 56px; height: 56px; font-size: 1.1rem; }

        .alert-custom { border-radius: var(--radius-md); border: none; padding: 1rem 1.25rem; display: flex; align-items: center; gap: 0.75rem; font-size: 0.85rem; }
        .page-header { margin-bottom: 1.75rem; }

        .card-custom .card-header {
            padding: 1.1rem 1.35rem;
            border-bottom: 1px solid var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: transparent;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--gray-800);
        }
        .card-custom .card-header i { color: var(--primary); font-size: 0.85rem; }
        .card-custom .card-body {
            padding: 1.35rem;
        }
        .card-custom .card-body.p-0 { padding: 0; }
        .card-custom .card-body.p-0 .table-responsive { border-radius: 0; }

        .stat-card .icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .stat-card .label {
            font-size: 0.78rem;
            color: var(--gray-400);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        .stat-card .value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--gray-900);
            letter-spacing: -0.03em;
            line-height: 1.2;
        }

        .nav-tabs {
            border-bottom: 1px solid var(--gray-200);
            gap: 0.25rem;
            padding: 0;
        }
        .nav-tabs .nav-link {
            border: none;
            color: var(--gray-500);
            font-size: 0.82rem;
            font-weight: 500;
            padding: 0.6rem 1rem;
            border-radius: var(--radius-sm) var(--radius-sm) 0 0;
            transition: var(--transition);
        }
        .nav-tabs .nav-link:hover { color: var(--gray-700); background: var(--gray-50); }
        .nav-tabs .nav-link.active {
            color: var(--primary);
            background: transparent;
            box-shadow: inset 0 -2px 0 var(--primary);
        }
        .nav-tabs .nav-link i { margin-right: 0.35rem; }

        .tab-content { margin-top: 0.25rem; }
        .tab-pane.fade { transition: opacity 0.2s ease; }

        .collapse { transition: all 0.25s ease; }

        .border-bottom { border-color: var(--gray-100) !important; }
        .text-muted { color: var(--gray-400) !important; }
        .fw-medium { font-weight: 600 !important; }
        .fw-semibold { font-weight: 600 !important; }

        a.text-dark { color: var(--gray-700) !important; transition: var(--transition); }
        a.text-dark:hover { color: var(--primary) !important; }
        a.text-primary { color: var(--primary) !important; }

        .page-link { border-radius: var(--radius-sm) !important; border: 1px solid var(--gray-200); color: var(--gray-600); font-size: 0.8rem; padding: 0.35rem 0.7rem; transition: var(--transition); background: #fff; margin: 0 1px; }
        .page-link:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-bg); }
        .page-item.active .page-link { background: var(--primary); border-color: var(--primary); color: #fff; }
        .page-item.disabled .page-link { background: transparent; border-color: var(--gray-100); color: var(--gray-300); }

        /* ==============================
           RESPONSIVE
           ============================== */
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
            .sidebar-toggle-btn { display: flex; }
            .content-wrapper { padding: 1.25rem; }
            .welcome-hero { padding: 1.5rem; border-radius: var(--radius-lg); }
            .stat-card .stat-value { font-size: 1.4rem; }
        }
        @media (min-width: 993px) {
            .sidebar { transform: translateX(0) !important; }
        }
        @media (max-width: 576px) {
            .content-wrapper { padding: 1rem; }
            .navbar-top { padding: 0.6rem 1rem; }
            .welcome-hero h2 { font-size: 1.15rem; }
            .stat-card { padding: 1rem; }
            .stat-card .stat-value { font-size: 1.25rem; }
            .notif-panel { width: 100%; right: -100%; }
            .table-premium thead th, .table-premium td { padding: 0.5rem 0.6rem; font-size: 0.72rem; }
            .user-dropdown-btn .user-info { display: none; }
        }

        .spinner-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.7);
            backdrop-filter: blur(4px);
            z-index: 9999;
            display: none;
            justify-content: center;
            align-items: center;
        }
        .spinner-overlay.show { display: flex; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="spinner-overlay" id="globalSpinner">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem; border-width: 3px;"></div>
    </div>

    <div class="toast-container-custom" id="toastContainer"></div>

    @auth
    @role('Admin')
        @include('layouts.sidebar-admin')
    @elserole('Doctor')
        @include('layouts.sidebar-doctor')
    @else
        @include('layouts.sidebar-patient')
    @endrole

    <div class="main-content">
        <nav class="navbar-top">
            <div class="d-flex align-items-center gap-3">
                <button class="sidebar-toggle-btn" onclick="document.querySelector('.sidebar').classList.toggle('show')" aria-label="Toggle sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="page-title-area">
                    <h5>@yield('page-title', 'Dashboard')</h5>
                    <small>@yield('page-subtitle', '')</small>
                </div>
            </div>
            <div class="navbar-actions">
                <a href="{{ route('search.index') }}" class="nav-icon-btn" title="Search">
                    <i class="fas fa-search"></i>
                </a>
                <a href="{{ route('messages.index') }}" class="nav-icon-btn" title="Messages">
                    <i class="fas fa-envelope"></i>
                    <span class="notif-dot" id="msgDot" style="display:none;"></span>
                </a>
                <button class="nav-icon-btn" onclick="toggleDarkMode()" title="Toggle Dark Mode">
                    <i class="fas fa-moon" id="darkModeIcon"></i>
                </button>
                <button class="nav-icon-btn" onclick="toggleNotifPanel()" title="Notifications">
                    <i class="fas fa-bell"></i>
                    <span class="notif-dot" id="notifDot" style="display:none;"></span>
                </button>

                <div class="dropdown">
                    <button class="user-dropdown-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="avatar">{{ substr(auth()->user()->name, 0, 2) }}</div>
                        <div class="user-info">
                            <div class="name">{{ auth()->user()->name }}</div>
                            <div class="role">{{ auth()->user()->roles->first()?->name ?? 'User' }}</div>
                        </div>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end dropdown-premium">
                        <div class="dropdown-header">ACCOUNT</div>
                        @role('Admin')
                        <a class="dropdown-item" href="{{ route('admin.settings') }}">
                            <i class="fas fa-cog"></i> Settings
                        </a>
                        @elserole('Doctor')
                        <a class="dropdown-item" href="{{ route('doctor.profile') }}">
                            <i class="far fa-user"></i> Profile
                        </a>
                        @else
                        <a class="dropdown-item" href="{{ route('patient.profile') }}">
                            <i class="far fa-user"></i> Profile
                        </a>
                        @endrole
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        <div class="content-wrapper">
            @if(session('success'))
                <div class="alert-premium alert-success fade-in mb-3">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert-premium alert-danger fade-in mb-3">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    {{-- Notification Panel --}}
    <div class="notif-overlay" id="notifOverlay" onclick="toggleNotifPanel()"></div>
    <div class="notif-panel" id="notifPanel">
        <div class="notif-panel-header">
            <h6><i class="fas fa-bell me-2" style="color:var(--primary);"></i>Notifications</h6>
            <div class="d-flex gap-1">
                <button class="btn-ghost btn-premium btn-sm-premium" onclick="markAllNotifRead()" title="Mark all read">
                    <i class="fas fa-check-double"></i>
                </button>
                <button class="btn-ghost btn-premium btn-sm-premium" onclick="toggleNotifPanel()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="notif-panel-body" id="notifPanelBody">
            <div id="notifLoading" class="text-center py-4" style="display:none;">
                <div class="spinner-border spinner-border-sm" style="color:var(--primary);" role="status"></div>
                <p class="mt-2" style="font-size:0.75rem;color:var(--gray-400);">Loading...</p>
            </div>
            <div class="empty-state" id="notifEmpty">
                <div class="empty-icon"><i class="fas fa-bell-slash"></i></div>
                <h6>No notifications</h6>
                <p>You're all caught up!</p>
            </div>
            <div id="notifList" style="display:none;"></div>
        </div>
        <div class="notif-panel-footer" id="notifFooter" style="display:none;">
            <a href="{{ route('notifications.index') }}" class="btn btn-premium btn-ghost btn-sm-premium w-100">
                <i class="fas fa-external-link-alt me-1"></i> View All Notifications
            </a>
        </div>
    </div>
    @endauth

    @guest
    <div class="content-wrapper p-0">
        @yield('content')
    </div>
    @endguest

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        $.ajaxSetup({ headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') } });

        AOS.init({
            duration: 500,
            once: true,
            offset: 20,
        });

        function showToast(message, type = 'success') {
            const icons = { success: 'fa-check-circle', error: 'fa-exclamation-circle', warning: 'fa-exclamation-triangle', info: 'fa-info-circle' };
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            toast.className = `toast-custom toast-${type}`;
            toast.innerHTML = `<i class="fas ${icons[type] || 'fa-info-circle'}"></i> ${message}`;
            container.appendChild(toast);
            setTimeout(() => {
                toast.style.animation = 'slideOutRight 0.3s ease forwards';
                setTimeout(() => toast.remove(), 300);
            }, 4000);
        }

        function showConfirm(title, text, callback) {
            Swal.fire({
                title, text, icon: 'warning',
                showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, proceed!', cancelButtonText: 'Cancel',
                borderRadius: '16px',
                background: '#fff',
                customClass: { popup: 'fade-in-up' }
            }).then((result) => { if (result.isConfirmed) callback(); });
        }

        function showSpinner() { document.getElementById('globalSpinner').classList.add('show'); }
        function hideSpinner() { document.getElementById('globalSpinner').classList.remove('show'); }

        function toggleNotifPanel() {
            const panel = document.getElementById('notifPanel');
            const overlay = document.getElementById('notifOverlay');
            const isOpen = panel.classList.contains('open');
            panel.classList.toggle('open');
            overlay.classList.toggle('show');
            if (!isOpen) loadNotifications();
        }

        function loadNotifications() {
            $('#notifLoading').show();
            $('#notifEmpty, #notifList, #notifFooter').hide();
            $.get('{{ route("notifications.recent") }}', function(data) {
                $('#notifLoading').hide();
                if (data.notifications && data.notifications.length > 0) {
                    let html = '';
                    data.notifications.forEach(function(n) {
                        const link = n.link || '{{ url("/notifications") }}/' + n.id;
                        html += '<a href="' + link + '" class="notif-item' + (n.read_at ? '' : ' unread') + '">';
                        html += '<div class="notif-icon" style="background:' + (n.color || '#6366f1') + '20;color:' + (n.color || '#6366f1') + ';"><i class="' + (n.icon || 'fas fa-bell') + '"></i></div>';
                        html += '<div class="notif-content"><div class="notif-title">' + n.title + '</div>';
                        html += '<div class="notif-text">' + n.message + '</div>';
                        html += '<div class="notif-time">' + timeAgo(n.created_at) + '</div></div></a>';
                    });
                    $('#notifList').html(html).show();
                    $('#notifFooter').show();
                } else {
                    $('#notifEmpty').show();
                }
                if (data.unread_count !== undefined) {
                    updateNotifDot(data.unread_count);
                }
            }).fail(function() {
                $('#notifLoading').hide();
                $('#notifEmpty').show();
            });
        }

        function updateNotifDot(count) {
            const dot = document.getElementById('notifDot');
            if (count > 0) { dot.style.display = 'block'; dot.textContent = count > 99 ? '99+' : count; }
            else { dot.style.display = 'none'; }
        }

        function updateMsgDot(count) {
            const dot = document.getElementById('msgDot');
            if (count > 0) { dot.style.display = 'block'; dot.textContent = count > 99 ? '99+' : count; }
            else { dot.style.display = 'none'; }
        }

        function markAllNotifRead() {
            $.post('{{ route("notifications.mark-all-read") }}', { _token: '{{ csrf_token() }}' })
            .done(function() {
                $('#notifList .notif-item').removeClass('unread');
                updateNotifDot(0);
                showToast('All notifications marked as read.', 'success');
            });
        }

        function timeAgo(dateStr) {
            const date = new Date(dateStr);
            const now = new Date();
            const diff = Math.floor((now - date) / 1000);
            if (diff < 60) return 'just now';
            if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
            if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
            return date.toLocaleDateString();
        }

        function loadCounts() {
            $.get('{{ route("notifications.unread-count") }}', function(data) {
                updateNotifDot(data.count);
            });
            $.get('{{ route("messages.unread-count") }}', function(data) {
                updateMsgDot(data.count);
            });
        }

        function toggleDarkMode() {
            const html = document.documentElement;
            const icon = document.getElementById('darkModeIcon');
            if (html.getAttribute('data-theme') === 'dark') {
                html.removeAttribute('data-theme');
                icon.className = 'fas fa-moon';
                localStorage.setItem('theme', 'light');
            } else {
                html.setAttribute('data-theme', 'dark');
                icon.className = 'fas fa-sun';
                localStorage.setItem('theme', 'dark');
            }
        }

        $(function() {
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.setAttribute('data-theme', 'dark');
                document.getElementById('darkModeIcon').className = 'fas fa-sun';
            }
            loadCounts();
            setInterval(loadCounts, 30000);
        });

        function animateCounter(el, target) {
            const duration = 1500;
            const start = 0;
            const startTime = performance.now();
            function update(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);
                el.textContent = Math.floor(start + (target - start) * eased).toLocaleString();
                if (progress < 1) requestAnimationFrame(update);
            }
            requestAnimationFrame(update);
        }

        function initCounters() {
            document.querySelectorAll('.counter-value[data-target]').forEach(el => {
                animateCounter(el, parseFloat(el.dataset.target));
            });
        }

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(initCounters, 200);
        });

        $(document).on('submit', '.ajax-form', function(e) {
            e.preventDefault();
            const form = $(this);
            const btn = form.find('[type="submit"]');
            const originalText = btn.html();
            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Processing...');
            $.ajax({
                url: form.attr('action'),
                method: form.attr('method') || 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                success: function(response) {
                    showToast(response.message || 'Success!');
                    if (response.redirect) window.location.href = response.redirect;
                    else if (form.data('reload')) location.reload();
                },
                error: function(xhr) {
                    const errors = xhr.responseJSON?.errors;
                    if (errors) {
                        let msg = '<ul class="mb-0 text-start">';
                        Object.values(errors).forEach(e => { msg += `<li>${e[0]}</li>`; });
                        msg += '</ul>';
                        Swal.fire({ icon: 'error', title: 'Validation Error', html: msg, borderRadius: '16px' });
                    } else {
                        showToast(xhr.responseJSON?.message || 'An error occurred', 'error');
                    }
                },
                complete: function() {
                    btn.prop('disabled', false).html(originalText);
                }
            });
        });

        $(document).on('click', '.delete-btn', function(e) {
            e.preventDefault();
            const url = $(this).attr('href') || $(this).data('url');
            showConfirm('Are you sure?', 'This action cannot be undone.', function() {
                showSpinner();
                $.ajax({ url, method: 'DELETE', success: function(r) {
                    hideSpinner();
                    showToast(r.message || 'Deleted successfully');
                    if ($(this).data('reload') !== false) location.reload();
                }, error: function() { hideSpinner(); showToast('Error deleting', 'error'); }});
            });
        });

        $(document).on('click', '[data-confirm]', function(e) {
            e.preventDefault();
            const msg = $(this).data('confirm') || 'Are you sure?';
            const url = $(this).attr('href') || $(this).data('url');
            showConfirm(msg, 'This action cannot be undone.', function() {
                window.location.href = url;
            });
        });

        $(document).ready(function() {
            $('.table-premium').each(function() {
                var $table = $(this);
                if ($table.closest('.dataTable').length || $table.data('no-datatable')) return;
                var hasRowspan = $table.find('td[rowspan], th[rowspan]').length;
                var hasColspan = $table.find('td[colspan], th[colspan]').length;
                if (hasRowspan || hasColspan) return;
                try {
                    $table.DataTable({
                        pageLength: 10,
                        lengthMenu: [[5, 10, 25, 50], [5, 10, 25, 50]],
                        language: { search: '', searchPlaceholder: 'Search...' },
                        dom: '<"d-flex justify-content-between align-items-center mb-3"<"d-flex align-items-center gap-2"l><"d-flex"f>>tip',
                        responsive: true,
                    });
                } catch(e) {}
            });
        });
    </script>
    @stack('scripts')
</body>
</html>