<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sistem Manajemen Tugas Sekolah - Kelola tugas, deadline, dan reminder dengan mudah">
    <title>@yield('title', 'Tugas Sekolah') — Sistem Manajemen Tugas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --bg-primary: #f5f6fa;
            --bg-secondary: #ffffff;
            --bg-card: rgba(255, 255, 255, 0.85);
            --bg-card-hover: rgba(255, 255, 255, 0.98);
            --border-color: rgba(0, 0, 0, 0.05);
            --border-glow: rgba(108, 92, 231, 0.2);
            --text-primary: #2d3748;
            --text-secondary: #4a5568;
            --text-muted: #a0aec0;
            --accent-indigo: #6c5ce7;
            --accent-indigo-light: #5f27cd;
            --accent-purple: #a55eea;
            --accent-cyan: #45aaf2;
            --accent-emerald: #2ed573;
            --accent-amber: #ffa502;
            --accent-rose: #ff6b81;
            --gradient-primary: linear-gradient(135deg, #70a1ff, #a55eea);
            --gradient-success: linear-gradient(135deg, #7bed9f, #2ed573);
            --gradient-warning: linear-gradient(135deg, #ffbe76, #ff7f50);
            --gradient-danger: linear-gradient(135deg, #ff8181, #ff6b81);
            --shadow-lg: 0 10px 30px rgba(0, 0, 0, 0.02), 0 1px 3px rgba(0, 0, 0, 0.01);
            --shadow-glow: 0 10px 25px rgba(108, 92, 231, 0.08);
            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-primary);
            color: var(--text-primary);
            min-height: 100vh;
            display: flex;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(ellipse at 15% 15%, rgba(112, 161, 255, 0.07) 0%, transparent 40%),
                        radial-gradient(ellipse at 85% 15%, rgba(165, 94, 234, 0.07) 0%, transparent 40%),
                        radial-gradient(ellipse at 50% 85%, rgba(46, 213, 115, 0.05) 0%, transparent 55%);
            z-index: 0;
            pointer-events: none;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 270px;
            min-height: 100vh;
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(20px);
            border-right: 1px solid var(--border-color);
            padding: 0;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            transition: var(--transition);
        }

        .sidebar-header {
            padding: 24px 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }

        .sidebar-brand-icon {
            width: 42px;
            height: 42px;
            background: var(--gradient-primary);
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(112, 161, 255, 0.25);
        }

        .sidebar-brand-text {
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand-text h1 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.2;
        }

        .sidebar-brand-text span {
            font-size: 11px;
            color: var(--text-muted);
            font-weight: 500;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-section-label {
            font-size: 10px;
            font-weight: 600;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 16px 12px 8px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: var(--radius-md);
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: var(--transition);
            position: relative;
        }

        .nav-link:hover {
            color: var(--accent-indigo);
            background: rgba(108, 92, 231, 0.05);
        }

        .nav-link.active {
            color: var(--accent-indigo);
            background: rgba(108, 92, 231, 0.08);
            font-weight: 600;
        }

        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 3px;
            height: 20px;
            background: var(--gradient-primary);
            border-radius: 0 4px 4px 0;
        }

        .nav-link-icon {
            width: 20px;
            text-align: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .nav-link-badge {
            margin-left: auto;
            background: var(--gradient-primary);
            color: white;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
            min-width: 22px;
            text-align: center;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            margin-left: 270px;
            padding: 30px;
            position: relative;
            z-index: 1;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 30px;
        }

        .page-header h2 {
            font-size: 28px;
            font-weight: 800;
            color: var(--text-primary);
            margin-bottom: 6px;
            letter-spacing: -0.5px;
        }

        .page-header p {
            font-size: 14px;
            color: var(--text-secondary);
        }

        .page-header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        /* ===== CARDS ===== */
        .card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 24px;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
        }

        .card:hover {
            border-color: var(--border-glow);
            box-shadow: var(--shadow-glow);
        }

        .card-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            letter-spacing: -0.2px;
        }

        /* ===== STAT CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            transition: var(--transition);
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-glow);
        }

        .stat-card-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 16px;
        }

        /* Soft category styles for stat cards */
        .stat-card.indigo {
            background: rgba(112, 161, 255, 0.08);
            border-color: rgba(112, 161, 255, 0.15);
        }
        .stat-card.indigo .stat-card-icon {
            background: rgba(112, 161, 255, 0.15);
        }
        .stat-card.indigo .stat-card-value {
            color: #2f3542;
        }

        .stat-card.amber {
            background: rgba(255, 165, 2, 0.08);
            border-color: rgba(255, 165, 2, 0.15);
        }
        .stat-card.amber .stat-card-icon {
            background: rgba(255, 165, 2, 0.15);
        }
        .stat-card.amber .stat-card-value {
            color: #d97706;
        }

        .stat-card.cyan {
            background: rgba(165, 94, 234, 0.08);
            border-color: rgba(165, 94, 234, 0.15);
        }
        .stat-card.cyan .stat-card-icon {
            background: rgba(165, 94, 234, 0.15);
        }
        .stat-card.cyan .stat-card-value {
            color: #8b5cf6;
        }

        .stat-card.rose {
            background: rgba(46, 213, 115, 0.08);
            border-color: rgba(46, 213, 115, 0.15);
        }
        .stat-card.rose .stat-card-icon {
            background: rgba(46, 213, 115, 0.15);
        }
        .stat-card.rose .stat-card-value {
            color: #10b981;
        }

        .stat-card-value {
            font-size: 32px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 6px;
            letter-spacing: -1px;
        }

        .stat-card-label {
            font-size: 13px;
            color: var(--text-secondary);
            font-weight: 600;
        }

        /* ===== TABLE ===== */
        .table-container {
            background: var(--bg-card);
            backdrop-filter: blur(20px);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .table-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .table-header h3 {
            font-size: 16px;
            font-weight: 700;
            color: var(--text-primary);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            padding: 14px 20px;
            text-align: left;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-secondary);
            border-bottom: 1px solid var(--border-color);
            background: rgba(0, 0, 0, 0.01);
            white-space: nowrap;
        }

        tbody td {
            padding: 16px 20px;
            font-size: 14px;
            color: var(--text-secondary);
            border-bottom: 1px solid rgba(0, 0, 0, 0.02);
            vertical-align: middle;
        }

        tbody tr {
            transition: var(--transition);
        }

        tbody tr:hover {
            background: rgba(108, 92, 231, 0.02);
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        /* ===== BADGES ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
            letter-spacing: 0.3px;
        }

        .badge-belum {
            background: rgba(255, 165, 2, 0.1);
            color: #d97706;
            border: 1px solid rgba(255, 165, 2, 0.15);
        }

        .badge-sedang {
            background: rgba(108, 92, 231, 0.1);
            color: #5f27cd;
            border: 1px solid rgba(108, 92, 231, 0.15);
        }

        .badge-selesai {
            background: rgba(46, 213, 115, 0.1);
            color: #10b981;
            border: 1px solid rgba(46, 213, 115, 0.15);
        }

        .badge-overdue {
            background: rgba(255, 107, 129, 0.1);
            color: #eb4d4b;
            border: 1px solid rgba(255, 107, 129, 0.15);
        }

        .badge-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .badge-belum .badge-dot { background: #ffa502; }
        .badge-sedang .badge-dot { background: #6c5ce7; }
        .badge-selesai .badge-dot { background: #2ed573; }
        .badge-overdue .badge-dot { background: #ff6b81; }

        /* ===== BUTTONS ===== */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: var(--radius-md);
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            border: none;
            cursor: pointer;
            text-decoration: none;
            transition: var(--transition);
            white-space: nowrap;
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 4px 15px rgba(112, 161, 255, 0.25);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(112, 161, 255, 0.35);
        }

        .btn-secondary {
            background: #ffffff;
            color: var(--text-secondary);
            border: 1px solid rgba(0, 0, 0, 0.08);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.01);
        }

        .btn-secondary:hover {
            background: rgba(108, 92, 231, 0.03);
            color: var(--accent-indigo);
            border-color: rgba(108, 92, 231, 0.25);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.02);
        }

        .btn-danger {
            background: rgba(255, 107, 129, 0.08);
            color: #ff6b81;
            border: 1px solid rgba(255, 107, 129, 0.15);
        }

        .btn-danger:hover {
            background: rgba(255, 107, 129, 0.15);
            transform: translateY(-1px);
        }

        .btn-success {
            background: rgba(46, 213, 115, 0.08);
            color: #2ed573;
            border: 1px solid rgba(46, 213, 115, 0.15);
        }

        .btn-success:hover {
            background: rgba(46, 213, 115, 0.15);
            transform: translateY(-1px);
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: var(--radius-sm);
        }

        .btn-icon {
            width: 36px;
            height: 36px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: var(--radius-sm);
        }

        .btn-group {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        /* ===== FORMS ===== */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 8px;
            letter-spacing: 0.3px;
        }

        .form-input,
        .form-select,
        .form-textarea {
            width: 100%;
            padding: 12px 16px;
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.08);
            border-radius: var(--radius-md);
            color: var(--text-primary);
            font-size: 14px;
            font-family: inherit;
            transition: var(--transition);
            outline: none;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.01);
        }

        .form-input:focus,
        .form-select:focus,
        .form-textarea:focus {
            border-color: var(--accent-indigo);
            box-shadow: 0 0 0 4px rgba(108, 92, 231, 0.1);
            background: #ffffff;
        }

        .form-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%23718096' viewBox='0 0 16 16'%3E%3Cpath d='M8 12L2 6h12z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 14px center;
            padding-right: 40px;
        }

        .form-select option {
            background: #ffffff;
            color: var(--text-primary);
        }

        .form-textarea {
            resize: vertical;
            min-height: 120px;
        }

        .form-error {
            color: #ff6b81;
            font-size: 12px;
            margin-top: 6px;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 14px 20px;
            border-radius: var(--radius-md);
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease-out;
        }

        .alert-success {
            background: rgba(46, 213, 115, 0.08);
            color: #2ed573;
            border: 1px solid rgba(46, 213, 115, 0.15);
        }

        .alert-danger {
            background: rgba(255, 107, 129, 0.08);
            color: #ff6b81;
            border: 1px solid rgba(255, 107, 129, 0.15);
        }

        /* ===== PAGINATION ===== */
        .pagination-wrapper {
            padding: 16px 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            border-top: 1px solid var(--border-color);
        }

        .pagination-wrapper nav span,
        .pagination-wrapper nav a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 12px;
            border-radius: var(--radius-sm);
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: var(--transition);
        }

        .pagination-wrapper nav a {
            color: var(--text-secondary);
            border: 1px solid rgba(0, 0, 0, 0.08);
            background: #ffffff;
        }

        .pagination-wrapper nav a:hover {
            color: var(--accent-indigo);
            background: rgba(108, 92, 231, 0.03);
            border-color: rgba(108, 92, 231, 0.25);
        }

        .pagination-wrapper nav span[aria-current="page"] span {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 2px 10px rgba(112, 161, 255, 0.2);
        }

        .pagination-wrapper nav span[aria-disabled="true"] span {
            color: var(--text-muted);
            opacity: 0.5;
            background: #ffffff;
            border: 1px solid rgba(0, 0, 0, 0.04);
        }

        /* ===== FILTER BAR ===== */
        .filter-bar {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .filter-bar .form-input,
        .filter-bar .form-select {
            width: auto;
            min-width: 180px;
            padding: 9px 14px;
            font-size: 13px;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 16px;
            opacity: 0.7;
        }

        .empty-state h3 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-primary);
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 14px;
            color: var(--text-secondary);
            margin-bottom: 20px;
        }

        /* ===== DETAIL GRID ===== */
        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .detail-item {
            padding: 16px;
            background: var(--bg-primary);
            border-radius: var(--radius-md);
            border: 1px solid var(--border-color);
        }

        .detail-item-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-secondary);
            margin-bottom: 6px;
        }

        .detail-item-value {
            font-size: 15px;
            color: var(--text-primary);
            font-weight: 600;
        }

        /* ===== TIMELINE ===== */
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 8px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: rgba(108, 92, 231, 0.1);
        }

        .timeline-item {
            position: relative;
            padding-bottom: 24px;
        }

        .timeline-item:last-child {
            padding-bottom: 0;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -26px;
            top: 4px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--accent-indigo);
            border: 2px solid var(--bg-secondary);
        }

        .timeline-item-date {
            font-size: 12px;
            color: var(--text-secondary);
            margin-bottom: 4px;
            font-weight: 600;
        }

        .timeline-item-content {
            font-size: 14px;
            color: var(--text-primary);
        }

        /* ===== ANIMATIONS ===== */
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-in {
            animation: fadeIn 0.4s ease-out;
        }

        /* ===== DELETE FORM (inline) ===== */
        .delete-form {
            display: inline;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
                padding: 20px;
            }

            .stats-grid {
                grid-template-columns: 1fr 1fr;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .detail-grid {
                grid-template-columns: 1fr;
            }

            .filter-bar {
                flex-direction: column;
            }

            .filter-bar .form-input,
            .filter-bar .form-select {
                width: 100%;
            }

            .page-header-actions {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        /* ===== SCROLLBAR ===== */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(108, 92, 231, 0.15);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(108, 92, 231, 0.3);
        }

        /* ===== GRID LAYOUTS ===== */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        @media (max-width: 768px) {
            .grid-2 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <a href="{{ route('dashboard') }}" class="sidebar-brand">
                <div class="sidebar-brand-icon">📚</div>
                <div class="sidebar-brand-text">
                    <h1>Tugas Sekolah</h1>
                    <span>Management System</span>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
            <span class="nav-section-label">Menu Utama</span>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" id="nav-dashboard">
                <span class="nav-link-icon">🏠</span>
                Dashboard
            </a>

            <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}" id="nav-tasks">
                <span class="nav-link-icon">📝</span>
                Tugas
            </a>

            <span class="nav-section-label">Pengaturan</span>
            <a href="{{ route('subjects.index') }}" class="nav-link {{ request()->routeIs('subjects.*') ? 'active' : '' }}" id="nav-subjects">
                <span class="nav-link-icon">📖</span>
                Mata Pelajaran
            </a>

            <a href="{{ route('reminders.index') }}" class="nav-link {{ request()->routeIs('reminders.*') ? 'active' : '' }}" id="nav-reminders">
                <span class="nav-link-icon">🔔</span>
                Reminder
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        @if(session('success'))
            <div class="alert alert-success" id="alert-success">
                <span>✅</span>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger" id="alert-errors">
                <span>❌</span>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <script>
        // Auto-dismiss alerts
        setTimeout(() => {
            const alert = document.getElementById('alert-success');
            if (alert) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                alert.style.transition = 'all 0.3s ease';
                setTimeout(() => alert.remove(), 300);
            }
        }, 4000);

        // Confirm delete
        document.querySelectorAll('.delete-form').forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    e.preventDefault();
                }
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
