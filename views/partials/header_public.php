<?php
// views/partials/header_public.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/auth.php';
require_once __DIR__ . '/../../models/Configuracion.php';

$configModel = new Configuracion();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Multi-Venta') ?> - Multi-Venta S.R.L.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --accent: <?= $configModel->get('color_acento', '#4f46e5') ?>;
        }
        
        /* ========== MODO CLARO ========== */
        [data-theme="light"] {
            --bg-body: #f3f4f6;
            --bg-card: #ffffff;
            --bg-navbar: #ffffff;
            --border-color: #e5e7eb;
            --text-primary: #111827;
            --text-secondary: #4b5563;
            --text-muted: #6b7280;
            --shadow: 0 2px 10px rgba(0,0,0,0.1);
            --shadow-hover: 0 10px 25px rgba(0,0,0,0.15);
        }
        
        /* ========== MODO OSCURO ========== */
        [data-theme="dark"] {
            --bg-body: #0f1117;
            --bg-card: #1a1d24;
            --bg-navbar: #1a1d24;
            --border-color: #2d2f3e;
            --text-primary: #e5e7eb;
            --text-secondary: #9ca3af;
            --text-muted: #6b7280;
            --shadow: 0 2px 10px rgba(0,0,0,0.3);
            --shadow-hover: 0 10px 25px rgba(0,0,0,0.5);
        }
        
        /* ========== FUERZA EL TEMA ========== */
        html[data-theme="dark"] body,
        html[data-theme="dark"] {
            background-color: #0f1117 !important;
            color: #e5e7eb !important;
        }
        
        html[data-theme="light"] body,
        html[data-theme="light"] {
            background-color: #f3f4f6 !important;
            color: #111827 !important;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--bg-body) !important;
            color: var(--text-primary) !important;
            transition: background 0.3s, color 0.3s;
        }
        
        /* Navbar */
        .public-navbar {
            background: var(--bg-navbar) !important;
            box-shadow: var(--shadow);
            padding: 0.8rem 0;
            border-bottom: 1px solid var(--border-color);
            transition: background 0.3s;
        }
        
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: var(--accent) !important;
        }
        
        .nav-link {
            color: var(--text-secondary) !important;
        }
        
        .nav-link:hover {
            color: var(--text-primary) !important;
        }
        
        /* Contenedores */
        .container {
            background: transparent !important;
        }
        
        .container h2,
        .container h1,
        .container h3,
        .container h4,
        .container h5,
        .container p {
            color: var(--text-primary) !important;
        }
        
        /* Hero */
        .hero-section {
            background: linear-gradient(135deg, var(--accent) 0%, #7c3aed 100%);
            padding: 5rem 0;
            color: white !important;
            text-align: center;
        }
        
        .hero-section h1,
        .hero-section p {
            color: white !important;
        }
        
        .hero-title {
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }
        
        .hero-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        /* Hero Banner Imagen */
        .hero-banner {
            width: 100%;
            overflow: hidden;
        }
        
        .hero-banner-img {
            width: 100%;
            height: auto;
            max-height: 500px;
            object-fit: cover;
            display: block;
        }
        
        /* Product Cards */
        .product-card {
            border: 1px solid var(--border-color) !important;
            border-radius: 12px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
            background: var(--bg-card) !important;
            height: 100%;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-hover);
        }
        
        .product-card-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        
        .product-card-body {
            padding: 1rem;
            background: var(--bg-card) !important;
        }
        
        .product-card-title {
            font-weight: 600;
            font-size: 1rem;
            margin-bottom: 0.5rem;
            color: var(--text-primary) !important;
        }
        
        .product-card-price {
            color: var(--accent) !important;
            font-weight: bold;
            font-size: 1.2rem;
        }
        
        .product-card-body .text-muted,
        .product-card-body small {
            color: var(--text-muted) !important;
        }
        
        /* Categorías */
        .category-btn,
        .btn-outline-secondary {
            padding: 0.5rem 1.2rem;
            border: 1px solid var(--border-color) !important;
            border-radius: 25px;
            background: var(--bg-card) !important;
            color: var(--text-secondary) !important;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .category-btn:hover,
        .btn-outline-secondary:hover {
            background: var(--accent) !important;
            color: #ffffff !important;
            border-color: var(--accent) !important;
        }
        
        /* Títulos */
        h2, h1, h3, h4, h5, h6 {
            color: var(--text-primary) !important;
        }
        
        /* Textos */
        .text-muted {
            color: var(--text-muted) !important;
        }
        
        /* Badges */
        .badge.bg-success {
            background-color: #10b981 !important;
            color: white !important;
        }
        
        .badge.bg-danger {
            background-color: #ef4444 !important;
            color: white !important;
        }
        
        .badge.bg-warning {
            background-color: #f59e0b !important;
            color: #000 !important;
        }
        
        /* Footer */
        .site-footer {
            background: var(--bg-card) !important;
            color: var(--text-secondary) !important;
            padding: 2rem 0;
            margin-top: 3rem;
            border-top: 1px solid var(--border-color);
        }
        
        .site-footer h6 {
            color: var(--text-primary) !important;
        }
        
        .site-footer a {
            color: var(--text-muted) !important;
            text-decoration: none;
        }
        
        .site-footer a:hover {
            color: var(--accent) !important;
        }
        
        .site-footer hr {
            border-color: var(--border-color) !important;
        }
        
        .site-footer-brand {
            font-size: 1.2rem;
            font-weight: bold;
            color: var(--text-primary) !important;
            margin-bottom: 0.5rem;
        }
        
        /* ========== BOTÓN DE TEMA ========== */
        .theme-toggle {
            background: var(--bg-card) !important;
            border: 2px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            cursor: pointer;
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-size: 0.95rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }
        
        .theme-toggle:hover {
            border-color: var(--accent) !important;
            background: var(--accent) !important;
            color: #ffffff !important;
        }
        
        /* Mostrar/ocultar según tema */
        [data-theme="dark"] .show-light { display: inline; }
        [data-theme="dark"] .show-dark { display: none; }
        [data-theme="light"] .show-light { display: none; }
        [data-theme="light"] .show-dark { display: inline; }
        
        /* Botones Bootstrap */
        .btn-primary {
            background: var(--accent) !important;
            border-color: var(--accent) !important;
            color: #ffffff !important;
        }
        
        .btn-outline-primary {
            color: var(--accent) !important;
            border-color: var(--accent) !important;
        }
        
        .btn-outline-primary:hover {
            background: var(--accent) !important;
            color: white !important;
        }
        
        /* Links */
        a {
            color: var(--accent);
        }
        
        a.text-decoration-none {
            color: var(--accent) !important;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-banner-img {
                max-height: 250px;
            }
            
            .hero-section {
                padding: 3rem 0;
            }
            
            .hero-title {
                font-size: 1.8rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
        }
    </style>
    <script>
        var BASE_URL = '<?= BASE_URL ?>';
        
        // Cargar tema guardado al iniciar
        (function() {
            var savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
        
        // Función para cambiar tema
        function toggleTheme() {
            var html = document.documentElement;
            var currentTheme = html.getAttribute('data-theme');
            var newTheme = currentTheme === 'light' ? 'dark' : 'light';
            html.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
        }
    </script>
</head>
<body>

<nav class="public-navbar navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="<?= BASE_URL ?>/index.php">
            <i class="bi bi-shop"></i> Multi-Venta
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="publicNav">
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>/index.php">Inicio</a>
                </li>
                
                <!-- BOTÓN TEMA OSCURO/CLARO -->
                <li class="nav-item">
                    <button class="theme-toggle" onclick="toggleTheme()" title="Cambiar modo">
                        <span class="show-light">☀️ Modo Claro</span>
                        <span class="show-dark">🌙 Modo Oscuro</span>
                    </button>
                </li>
                
                <?php if (isLoggedIn()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= BASE_URL ?>/admin/super_dashboard.php">
                            <i class="bi bi-speedometer2"></i> Panel
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-outline-danger btn-sm" href="<?= BASE_URL ?>/logout.php">
                            <i class="bi bi-box-arrow-right"></i> Salir
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-primary btn-sm" href="<?= BASE_URL ?>/login.php">
                            <i class="bi bi-person"></i> Ingresar
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>