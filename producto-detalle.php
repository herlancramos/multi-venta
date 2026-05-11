<?php
// producto-detalle.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/models/Producto.php';
require_once __DIR__ . '/models/Configuracion.php';

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: ' . BASE_URL);
    exit;
}

$productoModel = new Producto();
$configModel = new Configuracion();
$producto = $productoModel->findById($id);

if (!$producto) {
    header('Location: ' . BASE_URL);
    exit;
}

$mostrarPrecio = $configModel->get('mostrar_precio_publico') === '1';
$imagenes = $productoModel->getImagenes($id);
$pageTitle = $producto['nombre'];

include __DIR__ . '/views/partials/header_public.php';
?>

<div class="container py-5">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?= BASE_URL ?>">Inicio</a></li>
            <li class="breadcrumb-item active"><?= htmlspecialchars($producto['nombre']) ?></li>
        </ol>
    </nav>

    <div class="row g-4">
        <!-- Galería de imágenes -->
        <div class="col-12 col-md-6">
            <div class="mb-3">
                <?php if (!empty($imagenes)): ?>
                    <img src="<?= UPLOAD_URL ?>productos/<?= htmlspecialchars($imagenes[0]['ruta_imagen']) ?>" 
                         id="mainImage" class="img-fluid rounded" style="width: 100%; height: 400px; object-fit: cover;">
                    <div class="d-flex gap-2 mt-2 flex-wrap">
                        <?php foreach ($imagenes as $img): ?>
                            <img src="<?= UPLOAD_URL ?>productos/<?= htmlspecialchars($img['ruta_imagen']) ?>" 
                                 class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;"
                                 onclick="document.getElementById('mainImage').src = this.src">
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="bg-dark d-flex align-items-center justify-content-center rounded" style="height: 400px;">
                        <i class="bi bi-image fs-1 text-muted"></i>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Información del producto -->
        <div class="col-12 col-md-6">
            <h1 class="mb-2"><?= htmlspecialchars($producto['nombre']) ?></h1>
            <p class="text-muted mb-3">Categoría: <?= htmlspecialchars($producto['categoria_nombre'] ?? 'Sin categoría') ?></p>
            
            <?php if ($mostrarPrecio): ?>
                <div class="mb-3">
                    <span class="display-6 fw-bold" style="color: var(--accent);">
                        Bs. <?= number_format($producto['precio_venta'], 2) ?>
                    </span>
                    <?php if ($producto['precio_docena'] > 0): ?>
                        <span class="text-muted ms-2">/ unidad</span>
                        <div class="mt-1">
                            <span class="text-success">Precio por docena: Bs. <?= number_format($producto['precio_docena'], 2) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="mb-4">
                <p><?= nl2br(htmlspecialchars($producto['descripcion'] ?? 'Sin descripción')) ?></p>
            </div>

            <div class="mb-4">
                <h5>Stock disponible</h5>
                <?php 
                $totalStock = ($producto['stock_docenas'] * $producto['unidades_por_docena']) + $producto['stock_unidades'];
                ?>
                <div class="d-flex gap-3">
                    <?php if ($producto['stock_docenas'] > 0): ?>
                        <div class="text-center p-2 bg-dark rounded">
                            <div class="fw-bold"><?= $producto['stock_docenas'] ?></div>
                            <div class="small">Docenas</div>
                        </div>
                    <?php endif; ?>
                    <?php if ($producto['stock_unidades'] > 0): ?>
                        <div class="text-center p-2 bg-dark rounded">
                            <div class="fw-bold"><?= $producto['stock_unidades'] ?></div>
                            <div class="small">Unidades</div>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if ($totalStock <= 0): ?>
                    <div class="alert alert-warning mt-2">Producto agotado</div>
                <?php endif; ?>
            </div>

            <div class="d-flex gap-2">
                <?php if ($totalStock > 0): ?>
                    <a href="https://wa.me/59170000000?text=Hola, quiero información sobre <?= urlencode($producto['nombre']) ?>" 
                       class="btn btn-success" target="_blank">
                        <i class="bi bi-whatsapp"></i> Consultar por WhatsApp
                    </a>
                <?php else: ?>
                    <button class="btn btn-secondary" disabled>
                        <i class="bi bi-cart-x"></i> Agotado
                    </button>
                <?php endif; ?>
                <a href="<?= BASE_URL ?>" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Seguir comprando
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function showToast(msg, type) {
    let div = document.createElement('div');
    div.className = `alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed bottom-0 end-0 m-3`;
    div.innerHTML = msg;
    document.body.appendChild(div);
    setTimeout(() => div.remove(), 3000);
}
</script>

<?php include __DIR__ . '/views/partials/footer_public.php'; ?>