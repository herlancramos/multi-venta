<?php
// admin/perfil.php
$pageTitle = 'Mi Perfil';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireLogin();
require_once __DIR__ . '/../controllers/UsuarioController.php';

$ctrl = new UsuarioController();
$user = currentUser();
$usuario = $ctrl->findById($user['id']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nombre' => $_POST['nombre'] ?? '',
        'email' => $_POST['email'] ?? '',
        'telefono' => $_POST['telefono'] ?? '',
        'password' => $_POST['password'] ?? '',
        'rol' => $usuario['rol'],
        'estado' => $usuario['estado'],
        'tienda_id' => $usuario['tienda_asignada_id']
    ];
    
    $result = $ctrl->update($user['id'], $data);
    setFlash($result['success'] ? 'success' : 'error', $result['message']);
    redirect(BASE_URL . '/admin/perfil.php');
}

include __DIR__ . '/../views/partials/header_admin.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title">
                    <i class="bi bi-person-circle"></i> Mi Perfil
                </span>
            </div>
            <div class="p-4">
                <div class="text-center mb-4">
                    <div class="bg-primary mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle" 
                         style="width: 80px; height: 80px; font-size: 32px;">
                        <?= strtoupper(substr($usuario['nombre'], 0, 1)) ?>
                    </div>
                    <h5><?= htmlspecialchars($usuario['nombre']) ?></h5>
                    <p class="text-muted"><?= ucfirst(str_replace('_', ' ', $usuario['rol'])) ?></p>
                </div>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nombre completo</label>
                        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($usuario['nombre']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Correo electrónico</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($usuario['email']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nueva contraseña <small class="text-muted">(opcional)</small></label>
                        <input type="password" name="password" class="form-control" placeholder="Dejar vacío para no cambiar">
                    </div>
                    <hr>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-save"></i> Guardar cambios
                        </button>
                        <a href="<?= BASE_URL ?>/logout.php" class="btn btn-outline-danger">
                            <i class="bi bi-box-arrow-right"></i> Cerrar sesión
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>