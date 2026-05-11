<?php
// admin/solicitudes_pendientes.php
$pageTitle = 'Solicitudes de Vendedores';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireSuperAdmin();
require_once __DIR__ . '/../controllers/SolicitudController.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';

$ctrl = new SolicitudController();
$usuarioCtrl = new UsuarioController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $id = intval($_POST['solicitud_id'] ?? 0);
    $respuesta = $_POST['respuesta'] ?? '';
    
    if ($action === 'aprobar') {
        // Obtener datos de la solicitud
        $solicitudes = $ctrl->getPendientes();
        foreach ($solicitudes as $s) {
            if ($s['id'] == $id) {
                // Crear el usuario vendedor
                $usuarioCtrl->create([
                    'nombre' => $s['nombre_solicitado'],
                    'email' => $s['email_solicitado'],
                    'password' => 'vendedor123',
                    'rol' => 'vendedor',
                    'telefono' => $s['telefono_solicitado'],
                    'tienda_id' => $s['tienda_id']
                ]);
                break;
            }
        }
        $ctrl->aprobar($id, $respuesta);
        setFlash('success', 'Solicitud aprobada y vendedor creado correctamente');
    } elseif ($action === 'rechazar') {
        $ctrl->rechazar($id, $respuesta);
        setFlash('success', 'Solicitud rechazada');
    }
    redirect(BASE_URL . '/admin/solicitudes_pendientes.php');
}

$pendientes = $ctrl->getPendientes();

include __DIR__ . '/../views/partials/header_admin.php';
?>

<div class="table-card">
    <div class="table-card-header">
        <span class="table-card-title">
            <i class="bi bi-envelope-check"></i> Solicitudes Pendientes
            <span class="text-muted ms-2">(<?= count($pendientes) ?>)</span>
        </span>
    </div>

    <?php if (empty($pendientes)): ?>
        <div class="empty-state">
            <i class="bi bi-check-circle"></i>
            <p>No hay solicitudes pendientes</p>
        </div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Tienda</th>
                    <th>Admin</th>
                    <th>Vendedor Solicitado</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Motivo</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pendientes as $s): ?>
                <tr>
                    <td><?= htmlspecialchars($s['tienda_nombre']) ?></td>
                    <td><?= htmlspecialchars($s['admin_nombre']) ?></td>
                    <td><strong><?= htmlspecialchars($s['nombre_solicitado']) ?></strong></td>
                    <td><?= htmlspecialchars($s['email_solicitado']) ?></td>
                    <td><?= htmlspecialchars($s['telefono_solicitado'] ?? '-') ?></td>
                    <td><?= htmlspecialchars(mb_substr($s['motivo'] ?? '', 0, 50)) ?></td>
                    <td><?= date('d/m/Y', strtotime($s['fecha_solicitud'])) ?></td>
                    <td>
                        <button class="btn btn-sm btn-success" onclick="responderSolicitud(<?= $s['id'] ?>, 'aprobar')">
                            <i class="bi bi-check-lg"></i> Aprobar
                        </button>
                        <button class="btn btn-sm btn-danger" onclick="responderSolicitud(<?= $s['id'] ?>, 'rechazar')">
                            <i class="bi bi-x-lg"></i> Rechazar
                        </button>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<!-- Modal Respuesta -->
<div class="modal fade" id="modalRespuesta" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" id="respuestaAction">
                <input type="hidden" name="solicitud_id" id="respuestaSolicitudId">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalRespuestaTitle">Responder Solicitud</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Mensaje de respuesta</label>
                        <textarea name="respuesta" class="form-control" rows="3" placeholder="Ej: Aprobado, el vendedor fue creado..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary" id="btnConfirmarRespuesta">Confirmar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function responderSolicitud(id, action) {
    document.getElementById('respuestaAction').value = action;
    document.getElementById('respuestaSolicitudId').value = id;
    
    if (action === 'aprobar') {
        document.getElementById('modalRespuestaTitle').textContent = '✅ Aprobar Solicitud';
        document.getElementById('btnConfirmarRespuesta').className = 'btn btn-success';
        document.getElementById('btnConfirmarRespuesta').textContent = 'Aprobar y Crear Vendedor';
    } else {
        document.getElementById('modalRespuestaTitle').textContent = '❌ Rechazar Solicitud';
        document.getElementById('btnConfirmarRespuesta').className = 'btn btn-danger';
        document.getElementById('btnConfirmarRespuesta').textContent = 'Rechazar Solicitud';
    }
    
    new bootstrap.Modal(document.getElementById('modalRespuesta')).show();
}
</script>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>