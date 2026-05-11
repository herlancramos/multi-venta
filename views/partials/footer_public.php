<?php
// views/partials/footer_public.php
require_once __DIR__ . '/../../models/Configuracion.php';
$configModel = new Configuracion();

$nombreSistema = $configModel->get('nombre_sistema', 'Multi-Venta S.R.L.');
$footerTexto = $configModel->get('footer_texto', 'Sistema de administración y control de e-commerce');
$telefono = $configModel->get('telefono_contacto', '70000000');
$whatsapp = $configModel->get('whatsapp_contacto', '');
$email = $configModel->get('email_contacto', 'info@multi-venta.com');
?>
<footer class="site-footer">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <div class="site-footer-brand"><?= htmlspecialchars($nombreSistema) ?></div>
                <p><?= htmlspecialchars($footerTexto) ?></p>
            </div>
            <div class="col-md-4">
                <h6>Enlaces</h6>
                <ul class="list-unstyled">
                    <li><a href="<?= BASE_URL ?>/index.php" class="text-decoration-none text-muted">Inicio</a></li>
                    <?php if (isLoggedIn()): ?>
                        <li><a href="<?= BASE_URL ?>/admin/super_dashboard.php" class="text-decoration-none text-muted">Panel Admin</a></li>
                    <?php else: ?>
                        <li><a href="<?= BASE_URL ?>/login.php" class="text-decoration-none text-muted">Iniciar Sesión</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-4">
                <h6>Contacto</h6>
                <p><i class="bi bi-envelope"></i> <?= htmlspecialchars($email) ?></p>
                <?php if ($telefono): ?>
                    <p><i class="bi bi-telephone"></i> +591 <?= htmlspecialchars($telefono) ?></p>
                <?php endif; ?>
                <?php if ($whatsapp): ?>
                    <p><i class="bi bi-whatsapp"></i> +591 <?= htmlspecialchars($whatsapp) ?></p>
                <?php endif; ?>
            </div>
        </div>
        <hr class="bg-secondary">
        <div class="text-center">
            &copy; <?= date('Y') ?> <?= htmlspecialchars($nombreSistema) ?> - Todos los derechos reservados
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>/assets/js/app.js"></script>
</body>
</html>