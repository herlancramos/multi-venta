<?php
// admin/solicitar_vendedor.php
$pageTitle = 'Solicitar Vendedor';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireAdminTienda();
require_once __DIR__ . '/../controllers/SolicitudController.php';

$ctrl = new SolicitudController();
$tiendaId = currentTiendaId();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $ctrl->crear($_POST);
    setFlash($result['success'] ? 'success' : 'error', $result['message']);
    redirect(BASE_URL . '/admin/solicitar_vendedor.php');
}

$solicitudes = $ctrl->getPorTienda($tiendaId);

include __DIR__ . '/../views/partials/header_admin.php';
?>

<div class="row g-4">
    <div class="col-12 col-lg-5">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title"><i class="bi bi-person-plus"></i> Solicitar Nuevo Vendedor</span>
            </div>
            <div class="p-4">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nombre completo *</label>
                        <input type="text" name="nombre" class="form-control" required placeholder="Ej: Juan Pérez">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" name="email" class="form-control" required placeholder="Ej: juan@tienda.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control" placeholder="Ej: 73201655">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Motivo de la solicitud</label>
                        <textarea name="motivo" class="form-control" rows="3" placeholder="Ej: Necesito un vendedor para cubrir el turno de la tarde..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-send"></i> Enviar Solicitud
                    </button>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-lg-7">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title"><i class="bi bi-list-check"></i> Mis Solicitudes</span>
            </div>
            <?php if (empty($solicitudes)): ?>
                <div class="empty-state">
                    <i class="bi bi-inbox"></i>
                    <p>No has enviado ninguna solicitud</p>
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Vendedor</th>
                            <th>Email</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Respuesta</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($solicitudes as $s): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($s['nombre_solicitado']) ?></strong></td>
                            <td><?= htmlspecialchars($s['email_solicitado']) ?></td>
                            <td><?= date('d/m/Y', strtotime($s['fecha_solicitud'])) ?></td>
                            <td>
                                <?php if ($s['estado'] === 'pendiente'): ?>
                                    <span class="badge-status" style="background:rgba(245,158,11,0.15);color:#f59e0b;">⏳ Pendiente</span>
                                <?php elseif ($s['estado'] === 'aprobada'): ?>
                                    <span class="badge-status badge-active">✅ Aprobada</span>
                                <?php else: ?>
                                    <span class="badge-status badge-inactive">❌ Rechazada</span>
                                <?php endif; ?>
                            </td>
                            <td><small class="text-muted"><?= htmlspecialchars($s['respuesta'] ?? '-') ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>