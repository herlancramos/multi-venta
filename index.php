<?php
// index.php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/models/Producto.php';
require_once __DIR__ . '/models/Categoria.php';
require_once __DIR__ . '/models/Configuracion.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Banner.php';

$pageTitle = 'Inicio';
$productoModel = new Producto();
$categoriaModel = new Categoria();
$configModel = new Configuracion();
$tiendaModel = new Tienda();
$bannerModel = new Banner();

$tiendas = $tiendaModel->getAll(true);
$tiendaId = $_GET['tienda'] ?? ($tiendas[0]['id'] ?? null);
$categorias = $categoriaModel->getAll($tiendaId, true);
$productos = $productoModel->getAll(true, null, $tiendaId);
$banners = $bannerModel->getActivos($tiendaId);

$mostrarPrecio = $configModel->get('mostrar_precio_publico') === '1';

include __DIR__ . '/views/partials/header_public.php';
?>

<!-- ========== HERO / BANNER PRINCIPAL ========== -->
<?php if (!empty($banners)): ?>
    <!-- Carrusel de banners -->
    <div id="carouselBanners" class="carousel slide mb-5" data-bs-ride="carousel">
        <div class="carousel-inner">
            <?php foreach ($banners as $i => $b): ?>
            <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                <?php if ($b['imagen']): ?>
                    <img src="<?= UPLOAD_URL ?>banners/<?= htmlspecialchars($b['imagen']) ?>" 
                         class="d-block w-100" 
                         style="height: 400px; object-fit: cover;" 
                         alt="<?= htmlspecialchars($b['titulo']) ?>">
                <?php else: ?>
                    <div class="bg-primary d-flex align-items-center justify-content-center" style="height: 400px;">
                        <h2 class="text-white"><?= htmlspecialchars($b['titulo']) ?></h2>
                    </div>
                <?php endif; ?>
                <div class="carousel-caption d-none d-md-block">
                    <h3><?= htmlspecialchars($b['titulo']) ?></h3>
                    <p><?= htmlspecialchars($b['subtitulo']) ?></p>
                    <?php if ($b['enlace']): ?>
                        <a href="<?= htmlspecialchars($b['enlace']) ?>" class="btn btn-light">Ver más</a>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselBanners" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselBanners" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
<?php else: ?>
    <!-- Banner estático (cuando no hay banners de carrusel) -->
    <div class="hero-banner mb-5">
        <?php if (file_exists(__DIR__ . '/assets/img/banner-hero.jpg')): ?>
            <img src="<?= BASE_URL ?>/assets/img/banner-hero.jpg" 
                 alt="Multi-Venta" 
                 class="hero-banner-img">
        <?php else: ?>
            <div class="hero-section text-center">
                <div class="container">
                    <h1 class="hero-title">Bienvenido a Multi-Venta</h1>
                    <p class="hero-subtitle">El marketplace que centraliza tus compras</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<!-- Selector de Tienda -->
<?php if (count($tiendas) > 1): ?>
<div class="container mb-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-center gap-2 flex-wrap">
                <?php foreach ($tiendas as $t): ?>
                    <a href="?tienda=<?= $t['id'] ?>" 
                       class="btn <?= $tiendaId == $t['id'] ? 'btn-primary' : 'btn-outline-primary' ?>">
                        <?= htmlspecialchars($t['nombre']) ?>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Categorías -->
<div class="container mb-5">
    <h2 class="mb-4 section-title">Categorías</h2>
    <?php if (empty($categorias)): ?>
        <p class="text-muted">No hay categorías disponibles</p>
    <?php else: ?>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach ($categorias as $cat): ?>
            <a href="?categoria=<?= $cat['id'] ?>&tienda=<?= $tiendaId ?>" class="category-btn">
                <?php if ($cat['icono']): ?>
                    <i class="bi bi-<?= htmlspecialchars($cat['icono']) ?>"></i>
                <?php endif; ?>
                <?= htmlspecialchars($cat['nombre']) ?>
            </a>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Productos -->
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title">Productos Destacados</h2>
        <a href="#" class="text-decoration-none">Ver todos →</a>
    </div>

    <?php if (empty($productos)): ?>
        <div class="text-center py-5">
            <i class="bi bi-box-seam fs-1 text-muted"></i>
            <p class="mt-2 text-muted">No hay productos disponibles</p>
        </div>
    <?php else: ?>
    <div class="row g-4">
        <?php foreach ($productos as $p): 
            $totalStock = ($p['stock_docenas'] * $p['unidades_por_docena']) + $p['stock_unidades'];
        ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="product-card h-100">
                <?php if ($p['imagen_principal']): ?>
                    <img src="<?= UPLOAD_URL ?>productos/<?= htmlspecialchars($p['imagen_principal']) ?>" 
                         class="product-card-img" 
                         alt="<?= htmlspecialchars($p['nombre']) ?>">
                <?php else: ?>
                    <div class="product-card-img bg-dark d-flex align-items-center justify-content-center">
                        <i class="bi bi-image fs-1 text-muted"></i>
                    </div>
                <?php endif; ?>
                <div class="product-card-body">
                    <div class="text-muted small"><?= htmlspecialchars($p['categoria_nombre'] ?? '') ?></div>
                    <h5 class="product-card-title"><?= htmlspecialchars($p['nombre']) ?></h5>
                    <?php if ($mostrarPrecio): ?>
                        <div class="product-card-price">Bs. <?= number_format($p['precio_venta'], 2) ?></div>
                    <?php endif; ?>
                    <div class="mt-2">
                        <?php if ($totalStock <= 0): ?>
                            <span class="badge bg-danger">Sin stock</span>
                        <?php elseif ($totalStock <= $p['stock_minimo']): ?>
                            <span class="badge bg-warning text-dark">Últimas unidades</span>
                        <?php else: ?>
                            <span class="badge bg-success">En stock</span>
                        <?php endif; ?>
                    </div>
                    <a href="<?= BASE_URL ?>/producto-detalle.php?id=<?= $p['id'] ?>" 
                       class="btn btn-primary w-100 mt-3">Ver más</a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<!-- Estilos adicionales para el banner -->
<style>
/* ========== HERO BANNER ========== */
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

/* Hero con gradiente (sin imagen) */
.hero-section {
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    padding: 5rem 0;
    color: white;
    text-align: center;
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

/* Títulos de sección */
.section-title {
    font-weight: 600;
    color: var(--text-primary);
}

/* Responsive */
@media (max-width: 768px) {
    .hero-banner-img {
        max-height: 250px;
    }
    
    .hero-title {
        font-size: 1.8rem;
    }
    
    .hero-subtitle {
        font-size: 1rem;
    }
    
    .hero-section {
        padding: 3rem 0;
    }
}
</style>

<?php include __DIR__ . '/views/partials/footer_public.php'; ?>