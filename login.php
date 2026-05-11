<?php
// login.php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/controllers/AuthController.php';

// Si ya está logueado, redirigir según su rol
if (isLoggedIn()) {
    $user = currentUser();
    switch ($user['rol']) {
        case 'super_admin':
            redirect(BASE_URL . '/admin/super_dashboard.php');
            break;
        case 'admin_tienda':
            redirect(BASE_URL . '/admin/admin_dashboard.php');
            break;
        case 'vendedor':
            redirect(BASE_URL . '/admin/vendedor_dashboard.php');
            break;
        default:
            redirect(BASE_URL . '/');
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ctrl = new AuthController();
    $result = $ctrl->login($_POST['email'] ?? '', $_POST['password'] ?? '');
    
    if ($result['success']) {
        redirect($result['redirect']);
    } else {
        $error = $result['message'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Multi-Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }
        
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0f1117;
            position: relative;
            overflow: hidden;
        }
        
        /* Fondo con gradiente animado */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 50%, rgba(79, 70, 229, 0.3) 0%, transparent 50%),
                        radial-gradient(circle at 70% 20%, rgba(124, 58, 237, 0.3) 0%, transparent 50%),
                        radial-gradient(circle at 50% 80%, rgba(99, 102, 241, 0.2) 0%, transparent 50%);
            animation: rotate 20s linear infinite;
        }
        
        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Contenedor principal */
        .login-wrapper {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 900px;
            display: flex;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 80px rgba(0, 0, 0, 0.5);
        }
        
        /* Panel izquierdo - Logo/Marca */
        .login-panel-left {
            width: 50%;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #6366f1 100%);
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .login-panel-left::before {
            content: '';
            position: absolute;
            top: -50px;
            left: -50px;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        
        .login-panel-left::after {
            content: '';
            position: absolute;
            bottom: -80px;
            right: -80px;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }
        
        .login-logo-text {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.3rem;
            position: relative;
            z-index: 1;
            letter-spacing: 2px;
        }
        
        .login-logo-sub {
            font-size: 0.9rem;
            opacity: 0.9;
            letter-spacing: 3px;
            font-weight: 300;
            position: relative;
            z-index: 1;
        }
        
        /* Logo con colores originales */
        .login-logo-img {
            width: 180px;
            height: auto;
            margin: 2rem 0;
            position: relative;
            z-index: 1;
            animation: float 3s ease-in-out infinite;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            padding: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        
        .login-features {
            position: relative;
            z-index: 1;
            margin-top: 1.5rem;
        }
        
        .login-feature {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.8rem;
            font-size: 0.9rem;
            opacity: 0.9;
        }
        
        .login-feature i {
            font-size: 1.2rem;
        }
        
        /* Panel derecho - Formulario */
        .login-panel-right {
            width: 50%;
            background: #1a1d24;
            padding: 3rem 2.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .login-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #e5e7eb;
            margin-bottom: 0.5rem;
        }
        
        .login-subtitle {
            color: #6b7280;
            font-size: 0.9rem;
            margin-bottom: 2rem;
        }
        
        /* Inputs modernos */
        .input-group-modern {
            position: relative;
            margin-bottom: 1.5rem;
        }
        
        .input-group-modern input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            background: #0f1117;
            border: 2px solid #2d2f3e;
            border-radius: 12px;
            color: #e5e7eb;
            font-size: 0.95rem;
            transition: all 0.3s;
            outline: none;
        }
        
        .input-group-modern input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
        }
        
        .input-group-modern input::placeholder {
            color: #4b5563;
        }
        
        .input-group-modern .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            font-size: 1.2rem;
            transition: color 0.3s;
        }
        
        .input-group-modern input:focus + .input-icon,
        .input-group-modern input:focus ~ .input-icon {
            color: #4f46e5;
        }
        
        /* Checkbox recordar */
        .remember-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }
        
        .remember-check {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #9ca3af;
            font-size: 0.85rem;
            cursor: pointer;
        }
        
        .remember-check input {
            accent-color: #4f46e5;
            width: 16px;
            height: 16px;
        }
        
        .forgot-link {
            color: #4f46e5;
            font-size: 0.85rem;
            text-decoration: none;
            font-weight: 500;
        }
        
        .forgot-link:hover {
            color: #7c3aed;
            text-decoration: underline;
        }
        
        /* Botón Login */
        .btn-login {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            letter-spacing: 1px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.4);
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        }
        
        /* Volver al catálogo */
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .back-link a {
            color: #6b7280;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }
        
        .back-link a:hover {
            color: #e5e7eb;
        }
        
        /* Mensaje de error */
        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 1px solid rgba(239, 68, 68, 0.3);
            color: #ef4444;
            padding: 0.8rem 1rem;
            border-radius: 10px;
            font-size: 0.85rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
                max-width: 400px;
                margin: 1rem;
            }
            
            .login-panel-left {
                width: 100%;
                padding: 2rem 1.5rem;
            }
            
            .login-panel-right {
                width: 100%;
                padding: 2rem 1.5rem;
            }
            
            .login-logo-img {
                width: 140px;
                margin: 1rem 0;
                padding: 10px;
            }
            
            .login-logo-text {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-wrapper">
        <!-- Panel Izquierdo - Marca -->
        <div class="login-panel-left">
            <div class="login-logo-text">MULTI-VENTA</div>
            <div class="login-logo-sub">DIVERSIFICADA S.R.L.</div>
            
            <!-- LOGO CON COLORES ORIGINALES -->
            <img src="<?= BASE_URL ?>/assets/img/pqlogo.jpg" 
                 alt="Multi-Venta Logo" 
                 class="login-logo-img">
            
            <div class="login-features">
                <div class="login-feature">
                    <i class="bi bi-check-circle-fill"></i>
                    Gestión de inventario
                </div>
                <div class="login-feature">
                    <i class="bi bi-check-circle-fill"></i>
                    Control de ventas
                </div>
                <div class="login-feature">
                    <i class="bi bi-check-circle-fill"></i>
                    Reportes detallados
                </div>
                <div class="login-feature">
                    <i class="bi bi-check-circle-fill"></i>
                    Múltiples tiendas
                </div>
            </div>
        </div>
        
        <!-- Panel Derecho - Formulario -->
        <div class="login-panel-right">
            <h2 class="login-title">Iniciar Sesión</h2>
            <p class="login-subtitle">Ingresa tus credenciales para acceder</p>
            
            <?php if ($error): ?>
                <div class="alert-error">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <form method="POST">
                <div class="input-group-modern">
                    <input type="email" name="email" placeholder="Correo electrónico" required autofocus>
                    <i class="bi bi-envelope input-icon"></i>
                </div>
                
                <div class="input-group-modern">
                    <input type="password" name="password" placeholder="Contraseña" required>
                    <i class="bi bi-lock input-icon"></i>
                </div>
                
                <div class="remember-row">
                    <label class="remember-check">
                        <input type="checkbox">
                        Recordarme
                    </label>
                    <a href="#" class="forgot-link">¿Olvidaste tu contraseña?</a>
                </div>
                
                <button type="submit" class="btn-login">
                    INICIAR SESIÓN <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </form>
            
            <div class="back-link">
                <a href="<?= BASE_URL ?>/index.php">
                    <i class="bi bi-arrow-left"></i> Volver al catálogo
                </a>
            </div>
        </div>
    </div>

</body>
</html>