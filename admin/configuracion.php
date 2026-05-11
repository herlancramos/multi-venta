<?php
// admin/configuracion.php
$pageTitle = 'Configuración';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requireSuperAdmin();
require_once __DIR__ . '/../models/Configuracion.php';
require_once __DIR__ . '/../models/Banner.php';
require_once __DIR__ . '/../models/Tienda.php';

$configModel = new Configuracion();
$bannerModel = new Banner();
$tiendaModel = new Tienda();

// Obtener tienda_id (de la URL o la primera disponible)
$tiendas = $tiendaModel->getAll();
$tiendaId = $_GET['tienda'] ?? ($tiendas[0]['id'] ?? null);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'save_config') {
        $configModel->setMultiple($_POST);
        setFlash('success', 'Configuración guardada');
        redirect(BASE_URL . '/admin/configuracion.php');
    }
    
    if ($action === 'add_banner') {
        // Obtener tienda_id del formulario
        $bannerTiendaId = !empty($_POST['tienda_id']) ? intval($_POST['tienda_id']) : $tiendaId;
        
        $imagen = '';
        if (!empty($_FILES['imagen']['name'])) {
            $dir = UPLOAD_DIR . 'banners/';
            if (!is_dir($dir)) mkdir($dir, 0777, true);
            $ext = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            $imagen = 'banner_' . uniqid() . '.' . $ext;
            move_uploaded_file($_FILES['imagen']['tmp_name'], $dir . $imagen);
        }
        $bannerModel->create($bannerTiendaId, $_POST['titulo'], $_POST['subtitulo'], $imagen, $_POST['enlace'], $_POST['orden']);
        setFlash('success', 'Banner agregado correctamente');
        redirect(BASE_URL . '/admin/configuracion.php?tab=banners&tienda=' . $bannerTiendaId);
    }
    
    if ($action === 'delete_banner') {
        $bannerModel->delete(intval($_POST['banner_id']));
        setFlash('success', 'Banner eliminado correctamente');
        redirect(BASE_URL . '/admin/configuracion.php?tab=banners&tienda=' . $tiendaId);
    }
}

$config = $configModel->getAll();
$banners = $bannerModel->getAll($tiendaId);
$tiendas = $tiendaModel->getAll();
$activeTab = $_GET['tab'] ?? 'general';

include __DIR__ . '/../views/partials/header_admin.php';
?>

<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link <?= $activeTab === 'general' ? 'active' : '' ?>" href="?tab=general">
            <i class="bi bi-sliders"></i> General
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link <?= $activeTab === 'banners' ? 'active' : '' ?>" href="?tab=banners">
            <i class="bi bi-images"></i> Banners
        </a>
    </li>
</ul>

<div class="tab-content">
    <!-- Tab General -->
    <div class="tab-pane fade <?= $activeTab === 'general' ? 'show active' : '' ?>">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title">Configuración del Sistema</span>
            </div>
            <div class="p-4">
                <form method="POST">
                    <input type="hidden" name="action" value="save_config">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Nombre del sistema</label>
                            <input type="text" name="nombre_sistema" class="form-control" value="<?= htmlspecialchars($config['nombre_sistema'] ?? 'Multi-Venta') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono de contacto</label>
                            <input type="text" name="telefono_contacto" class="form-control" value="<?= htmlspecialchars($config['telefono_contacto'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">WhatsApp</label>
                            <input type="text" name="whatsapp_contacto" class="form-control" value="<?= htmlspecialchars($config['whatsapp_contacto'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Dirección</label>
                            <input type="text" name="direccion_central" class="form-control" value="<?= htmlspecialchars($config['direccion_central'] ?? '') ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Descripción del hero</label>
                            <textarea name="descripcion_hero" class="form-control" rows="2"><?= htmlspecialchars($config['descripcion_hero'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Texto del footer</label>
                            <input type="text" name="footer_texto" class="form-control" value="<?= htmlspecialchars($config['footer_texto'] ?? '') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Color acento</label>
                            <input type="color" name="color_acento" class="form-control" value="<?= htmlspecialchars($config['color_acento'] ?? '#4f46e5') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="form-check form-switch mt-4">
                                <input class="form-check-input" type="checkbox" name="mostrar_precio_publico" id="mostrarPrecio" value="1" <?= ($config['mostrar_precio_publico'] ?? '0') === '1' ? 'checked' : '' ?>>
                                <label class="form-check-label" for="mostrarPrecio">Mostrar precio en catálogo</label>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Guardar Configuración
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Tab Banners -->
    <div class="tab-pane fade <?= $activeTab === 'banners' ? 'show active' : '' ?>">
        <!-- Selector de Tienda para Banners -->
        <?php if (count($tiendas) > 1): ?>
        <div class="mb-3">
            <label class="form-label">Filtrar por tienda:</label>
            <select class="form-select" style="width: 250px;" onchange="location.href='?tab=banners&tienda='+this.value">
                <option value="">Todas las tiendas</option>
                <?php foreach ($tiendas as $t): ?>
                    <option value="<?= $t['id'] ?>" <?= $tiendaId == $t['id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($t['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php endif; ?>

        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title">Banners del Carrusel</span>
                <button type="button" class="btn btn-primary btn-sm" onclick="abrirModalBanner()">
                    <i class="bi bi-plus-lg"></i> Agregar Banner
                </button>
            </div>
            
            <?php if (empty($banners)): ?>
                <div class="empty-state">
                    <i class="bi bi-images"></i>
                    <p>No hay banners registrados</p>
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Imagen</th>
                            <th>Título</th>
                            <th>Tienda</th>
                            <th>Orden</th>
                            <th>Estado</th>
                            <th style="width: 90px;">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($banners as $b): ?>
                        <tr>
                            <td>
                                <?php if ($b['imagen']): ?>
                                    <img src="<?= UPLOAD_URL ?>banners/<?= htmlspecialchars($b['imagen']) ?>" style="width: 60px; height: 40px; object-fit: cover; border-radius: 4px;">
                                <?php else: ?>
                                    <div class="bg-dark" style="width: 60px; height: 40px;"></div>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($b['titulo']) ?></td>
                            <td><small class="text-muted">ID: <?= $b['tienda_id'] ?? '-' ?></small></td>
                            <td><?= $b['orden'] ?></td>
                            <td>
                                <span class="badge-status <?= $b['activo'] ? 'badge-active' : 'badge-inactive' ?>">
                                    <?= $b['activo'] ? 'Activo' : 'Inactivo' ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger" onclick="eliminarBanner(<?= $b['id'] ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Modal Banner -->
<div class="modal fade" id="modalBanner" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_banner">
                
                <!-- Selección de tienda -->
                <div class="modal-header">
                    <h5 class="modal-title">Agregar Banner</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <?php if (count($tiendas) > 1): ?>
                    <div class="mb-3">
                        <label class="form-label">Tienda *</label>
                        <select name="tienda_id" class="form-select" required>
                            <option value="">Seleccionar tienda</option>
                            <?php foreach ($tiendas as $t): ?>
                                <option value="<?= $t['id'] ?>" <?= $tiendaId == $t['id'] ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($t['nombre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php else: ?>
                        <input type="hidden" name="tienda_id" value="<?= $tiendaId ?>">
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label">Imagen *</label>
                        <input type="file" name="imagen" class="form-control" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Título</label>
                        <input type="text" name="titulo" class="form-control" placeholder="Ej: ¡Ofertas de Verano!">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Subtítulo</label>
                        <input type="text" name="subtitulo" class="form-control" placeholder="Ej: Hasta 50% de descuento">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Enlace</label>
                        <input type="text" name="enlace" class="form-control" placeholder="https://...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Orden</label>
                        <input type="number" name="orden" class="form-control" value="0" min="0">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function abrirModalBanner() {
    new bootstrap.Modal(document.getElementById('modalBanner')).show();
}

function eliminarBanner(id) {
    if (confirm('¿Eliminar este banner?')) {
        var form = document.createElement('form');
        form.method = 'POST';
        form.innerHTML = '<input type="hidden" name="action" value="delete_banner">' +
                        '<input type="hidden" name="banner_id" value="' + id + '">';
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>