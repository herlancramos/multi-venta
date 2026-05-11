<?php
// registro.php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/controllers/UsuarioController.php';

// Si ya está logueado, redirigir
if (isLoggedIn()) {
    redirect(BASE_URL);
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ctrl = new UsuarioController();
    
    $data = [
        'nombre' => $_POST['nombre'] ?? '',
        'email' => $_POST['email'] ?? '',
        'password' => $_POST['password'] ?? '',
        'telefono' => $_POST['telefono'] ?? '',
        'rol' => 'cliente'
    ];
    
    $result = $ctrl->create($data);
    
    if ($result['success']) {
        $success = 'Registro exitoso. Ya puedes iniciar sesión.';
    } else {
        $error = $result['message'];
    }
}

$pageTitle = 'Registro';
include __DIR__ . '/views/partials/header_public.php';
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-6 col-lg-5">
            <div class="card bg-dark border-secondary">
                <div class="card-body p-4">
                    <h2 class="text-center mb-4">Crear una cuenta</h2>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <?php if ($success): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                        <div class="text-center mt-3">
                            <a href="<?= BASE_URL ?>/login.php" class="btn btn-primary">Iniciar Sesión</a>
                        </div>
                    <?php else: ?>
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Nombre completo *</label>
                                <input type="text" name="nombre" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Correo electrónico *</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="telefono" class="form-control">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Contraseña *</label>
                                <input type="password" name="password" class="form-control" required minlength="6">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-2">
                                <i class="bi bi-person-plus"></i> Registrarse
                            </button>
                        </form>
                        <div class="text-center mt-3">
                            <a href="<?= BASE_URL ?>/login.php" class="text-decoration-none">¿Ya tienes cuenta? Inicia sesión</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/views/partials/footer_public.php'; ?>