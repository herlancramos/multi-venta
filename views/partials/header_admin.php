<?php
// views/partials/header_admin.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
requireLogin();
$flash = getFlash();
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="es" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Panel') ?> - Multi-Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --accent: #4f46e5;
            --bg-dark: #0f1117;
            --bg-card: #1a1d24;
            --border-color: #2d2f3e;
            --text-primary: #e5e7eb;
            --text-secondary: #9ca3af;
            --text-muted: #6b7280;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #3b82f6;
            --radius-md: 8px;
            --radius-lg: 12px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-dark);
            color: var(--text-primary);
        }
        
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .admin-main {
            flex: 1;
            margin-left: 280px;
            transition: margin-left 0.3s;
        }
        
        .admin-main.collapsed {
            margin-left: 80px;
        }
        
        .admin-topbar {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
            padding: 0.8rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .admin-content {
            padding: 1.5rem;
        }
        
        .topbar-user-name {
            color: #e5e7eb !important;
            font-weight: 500;
        }
        
        .topbar-user-role {
            color: #ffffff !important;
            font-weight: 600;
        }
        
        .stat-card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            padding: 1rem;
            border: 1px solid var(--border-color);
            transition: transform 0.2s;
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
        }
        
        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: var(--radius-md);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
        }
        
        .stat-icon.green { background: rgba(16,185,129,0.15); color: var(--success); }
        .stat-icon.purple { background: rgba(139,92,246,0.15); color: #a78bfa; }
        .stat-icon.red { background: rgba(239,68,68,0.15); color: var(--danger); }
        .stat-icon.blue { background: rgba(59,130,246,0.15); color: var(--info); }
        .stat-icon.yellow { background: rgba(245,158,11,0.15); color: var(--warning); }
        
        .stat-value {
            font-size: 1.5rem;
            font-weight: 700;
        }
        
        .stat-label {
            font-size: 0.75rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table-card {
            background: var(--bg-card);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
            overflow: hidden;
            margin-bottom: 1.5rem;
        }
        
        .table-card-header {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        
        .table-card-title {
            font-weight: 600;
            font-size: 1rem;
        }
        
        /* ========== TABLAS ========== */
        .table {
            background-color: #1a1d24 !important;
            color: #e5e7eb !important;
            margin-bottom: 0;
        }
        
        .table th {
            background-color: #1a1d24 !important;
            color: #9ca3af !important;
            border-bottom: 2px solid #2d2f3e !important;
            font-weight: 500;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0.75rem 1rem;
        }
        
        .table td {
            background-color: #1a1d24 !important;
            color: #e5e7eb !important;
            border-bottom: 1px solid #2d2f3e !important;
            vertical-align: middle;
            padding: 0.75rem 1rem;
        }
        
        /* ✅ TEXTOS BLANCOS EN TABLAS */
        .table td strong {
            color: #ffffff !important;
        }
        
        .table td .text-muted,
        .table td small {
            color: #9ca3af !important;
        }
        
        .table tbody tr:hover td {
            background-color: rgba(79, 70, 229, 0.1) !important;
        }
        
        .table tfoot td,
        .table tfoot th {
            background-color: #0f1117 !important;
            color: #e5e7eb !important;
            border-top: 2px solid #2d2f3e !important;
            font-weight: bold;
        }
        
        .badge-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-block;
        }
        
        .badge-active { background: rgba(16,185,129,0.15); color: var(--success); border: 1px solid rgba(16,185,129,0.3); }
        .badge-inactive { background: rgba(107,114,128,0.15); color: var(--text-muted); border: 1px solid rgba(107,114,128,0.3); }
        .badge-admin { background: rgba(59,130,246,0.15); color: var(--info); border: 1px solid rgba(59,130,246,0.3); }
        .badge-vendor { background: rgba(16,185,129,0.15); color: var(--success); border: 1px solid rgba(16,185,129,0.3); }
        .badge-qr { background: rgba(139,92,246,0.15); color: #a78bfa; border: 1px solid rgba(139,92,246,0.3); }
        .badge-efectivo { background: rgba(16,185,129,0.15); color: var(--success); border: 1px solid rgba(16,185,129,0.3); }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--text-muted);
        }
        
        .empty-state i {
            font-size: 3rem;
            margin-bottom: 1rem;
            display: block;
        }
        
        .text-money { font-family: monospace; font-weight: 600; }
        .text-success { color: var(--success) !important; }
        .text-danger { color: var(--danger) !important; }
        .text-warning { color: var(--warning) !important; }
        
        .btn-primary {
            background: var(--accent);
            border: none;
        }
        
        .btn-primary:hover {
            background: #4338ca;
            transform: translateY(-1px);
        }
        
        .btn-outline-primary {
            color: var(--accent);
            border-color: var(--accent);
        }
        
        .btn-outline-primary:hover {
            background: var(--accent);
            color: white;
        }
        
        .btn-outline-danger {
            color: var(--danger);
            border-color: var(--danger);
        }
        
        .btn-outline-danger:hover {
            background: var(--danger);
            color: white;
        }
        
        .form-control, .form-select {
            background-color: #0f1117 !important;
            border: 1px solid #2d2f3e !important;
            color: #e5e7eb !important;
        }
        
        .form-control:focus, .form-select:focus {
            background-color: #0f1117 !important;
            border-color: var(--accent) !important;
            color: #e5e7eb !important;
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25) !important;
        }
        
        .form-label { color: var(--text-secondary); font-weight: 500; }
        .form-control::placeholder { color: #6b7280 !important; }
        
        .table-card-header input,
        .table-card-header select {
            background-color: #0f1117 !important;
            border: 1px solid #2d2f3e !important;
            color: #e5e7eb !important;
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
        }
        
        .nav-tabs { border-bottom: 1px solid var(--border-color); }
        
        .nav-tabs .nav-link {
            color: var(--text-secondary);
            border: none;
            padding: 0.6rem 1.2rem;
        }
        
        .nav-tabs .nav-link:hover {
            color: var(--text-primary);
            border: none;
        }
        
        .nav-tabs .nav-link.active {
            background: transparent;
            color: var(--accent);
            border: none;
            border-bottom: 2px solid var(--accent);
        }
        
        .alert { border-radius: var(--radius-md); }
        
        .alert-success {
            background: rgba(16,185,129,0.15);
            border: 1px solid rgba(16,185,129,0.3);
            color: var(--success);
        }
        
        .alert-danger {
            background: rgba(239,68,68,0.15);
            border: 1px solid rgba(239,68,68,0.3);
            color: var(--danger);
        }
        
        .alert-info {
            background: rgba(59,130,246,0.15);
            border: 1px solid rgba(59,130,246,0.3);
            color: var(--info);
        }
        
        /* ========== MODALES ========== */
        .modal-content {
            background-color: #1a1d24 !important;
            border: 1px solid #2d2f3e !important;
            color: #e5e7eb !important;
        }
        
        .modal-header {
            border-bottom: 1px solid #2d2f3e !important;
            position: sticky !important;
            top: 0 !important;
            background: #1a1d24 !important;
            z-index: 5 !important;
        }
        
        .modal-body {
            color: #e5e7eb !important;
            max-height: 60vh !important;
            overflow-y: auto !important;
        }
        
        .modal-footer {
            border-top: 1px solid #2d2f3e !important;
            position: sticky !important;
            bottom: 0 !important;
            background: #1a1d24 !important;
            z-index: 5 !important;
            padding: 1rem 1.5rem !important;
        }
        
        .modal-title { color: #e5e7eb !important; }
        .modal .form-label { color: #9ca3af !important; font-weight: 500; }
        
        .modal .form-control,
        .modal .form-select {
            background-color: #0f1117 !important;
            border: 1px solid #2d2f3e !important;
            color: #e5e7eb !important;
        }
        
        .modal .form-control:focus,
        .modal .form-select:focus {
            border-color: #4f46e5 !important;
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25) !important;
        }
        
        .modal .btn-close {
            filter: invert(1) grayscale(100%) brightness(200%);
        }
        
        .modal .btn {
            padding: 0.6rem 1.5rem !important;
            font-weight: 600 !important;
        }
        
        .modal .btn-secondary {
            background-color: #374151 !important;
            border-color: #4b5563 !important;
            color: #e5e7eb !important;
        }
        
        .modal .btn-secondary:hover {
            background-color: #4b5563 !important;
        }
        
        .modal .btn-primary {
            background-color: #4f46e5 !important;
            border-color: #4f46e5 !important;
            color: #ffffff !important;
        }
        
        .modal select option {
            background-color: #1a1d24 !important;
            color: #e5e7eb !important;
        }
        
        @media (max-width: 991px) {
            .admin-main {
                margin-left: 0;
            }
        }
    </style>
    <script>
        var BASE_URL = '<?= BASE_URL ?>';
        var userRole = '<?= $user['rol'] ?? "" ?>';
    </script>
</head>
<body>
<div class="admin-wrapper">

<?php include __DIR__ . '/sidebar_admin.php'; ?>

<div class="admin-main">
    <header class="admin-topbar">
        <button type="button" id="sidebarToggle" style="background:none;border:none;color:var(--text-secondary);cursor:pointer;font-size:1.3rem;">
            <i class="bi bi-list"></i>
        </button>
        <div class="topbar-title fw-bold"><?= htmlspecialchars($pageTitle ?? 'Panel') ?></div>
        <div>
            <span class="topbar-user-name me-2"><?= htmlspecialchars($user['nombre']) ?></span>
            <span class="badge-status topbar-user-role <?= $user['rol'] === 'super_admin' ? 'badge-admin' : '' ?>">
                <?= ucfirst(str_replace('_', ' ', $user['rol'] ?? '')) ?>
            </span>
        </div>
    </header>

    <?php if ($flash): ?>
    <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'danger' ?> m-3 mb-0">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
    <?php endif; ?>

    <div class="admin-content">