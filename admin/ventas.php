<?php
// admin/ventas.php
$pageTitle = 'Ventas';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
requirePersonalTienda();
require_once __DIR__ . '/../controllers/VentaController.php';
require_once __DIR__ . '/../controllers/ProductoController.php';
require_once __DIR__ . '/../controllers/UsuarioController.php';

$ventaCtrl = new VentaController();
$productoCtrl = new ProductoController();
$usuarioCtrl = new UsuarioController();
$tiendaId = currentTiendaId();
$currentUser = currentUser();

// Procesar nueva venta via AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['ajax'])) {
    header('Content-Type: application/json');
    $items = json_decode($_POST['items'] ?? '[]', true);
    $tipoPago = $_POST['tipo_pago'] ?? 'efectivo';
    $clienteId = !empty($_POST['cliente_id']) ? intval($_POST['cliente_id']) : null;
    
    try {
        $result = $ventaCtrl->create($items, $tipoPago, $clienteId);
        echo json_encode($result);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

// Procesar ver detalle via AJAX
if (isset($_GET['action']) && $_GET['action'] === 'detalle' && isset($_GET['id'])) {
    header('Content-Type: application/json');
    $venta = $ventaCtrl->findById(intval($_GET['id']));
    if ($venta) {
        echo json_encode($venta);
    } else {
        echo json_encode(['error' => 'Venta no encontrada']);
    }
    exit;
}

// Procesar anular venta via AJAX
if (isset($_GET['action']) && $_GET['action'] === 'anular' && isset($_GET['id'])) {
    header('Content-Type: application/json');
    $motivo = $_GET['motivo'] ?? 'Sin motivo';
    $result = $ventaCtrl->anular(intval($_GET['id']), $motivo);
    echo json_encode($result);
    exit;
}

// Obtener datos
$ventas = $ventaCtrl->getAll($tiendaId);
$productos = $productoCtrl->getAll(true, null, $tiendaId);
$clientes = $usuarioCtrl->getClientes();
$stats = $ventaCtrl->getStats($tiendaId);

include __DIR__ . '/../views/partials/header_admin.php';
?>

<style>
.producto-item {
    cursor: pointer;
    transition: background 0.2s;
}
.producto-item:hover {
    background: rgba(79, 70, 229, 0.1);
}
.carrito-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 12px;
    border-bottom: 1px solid #2d2f3e;
    color: #e5e7eb;
}
.carrito-item:last-child {
    border-bottom: none;
}
.carrito-item .text-muted {
    color: #9ca3af !important;
}
/* Estilos para los botones de tipo de pago */
.tipo-pago-label {
    cursor: pointer;
    transition: all 0.2s;
}
.tipo-pago-label.active {
    background: #4f46e5 !important;
    color: white !important;
    border-color: #4f46e5 !important;
}
</style>

<!-- Stats -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Ventas Hoy</div>
                    <div class="stat-value">Bs. <?= number_format($stats['total_hoy'], 2) ?></div>
                </div>
                <div class="stat-icon green"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between">
                <div>
                    <div class="stat-label">Ventas del Mes</div>
                    <div class="stat-value">Bs. <?= number_format($stats['total_mes'], 2) ?></div>
                </div>
                <div class="stat-icon purple"><i class="bi bi-graph-up"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabs -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabNuevaVenta">
            <i class="bi bi-cart3"></i> Nueva Venta
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabHistorial">
            <i class="bi bi-clock-history"></i> Historial
        </button>
    </li>
</ul>

<div class="tab-content">
    <!-- Tab Nueva Venta -->
    <div class="tab-pane fade show active" id="tabNuevaVenta">
        <div class="row g-4">
            <!-- Lista de productos -->
            <div class="col-12 col-lg-6">
                <div class="table-card">
                    <div class="table-card-header">
                        <span class="table-card-title">Productos</span>
                        <input type="text" id="buscarProducto" class="form-control form-control-sm" placeholder="Buscar..." style="width: 200px;">
                    </div>
                    <div style="max-height: 500px; overflow-y: auto;">
                        <table class="table">
                            <tbody id="listaProductos">
                                <?php foreach ($productos as $p): ?>
                                <tr class="producto-item" data-id="<?= $p['id'] ?>" data-nombre="<?= htmlspecialchars($p['nombre']) ?>" data-precio="<?= $p['precio_venta'] ?>" data-precio-docena="<?= $p['precio_docena'] ?>" data-stock="<?= $p['stock'] ?>">
                                    <td style="width: 50px;">
                                        <?php if ($p['imagen_principal']): ?>
                                            <img src="<?= UPLOAD_URL ?>productos/<?= htmlspecialchars($p['imagen_principal']) ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px;">
                                        <?php else: ?>
                                            <div class="bg-dark text-center" style="width: 40px; height: 40px; line-height: 40px; border-radius: 6px;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($p['nombre']) ?></strong>
                                        <div class="small text-muted">Stock: <?= $p['stock'] ?> uni</div>
                                    </td>
                                    <td class="text-nowrap">
                                        <button class="btn btn-sm btn-primary" onclick="agregarAlCarrito(<?= $p['id'] ?>, '<?= addslashes($p['nombre']) ?>', <?= $p['precio_venta'] ?>, <?= $p['precio_docena'] ?>, <?= $p['stock'] ?>)">
                                            <i class="bi bi-plus"></i> Agregar
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Carrito -->
            <div class="col-12 col-lg-6">
                <div class="table-card">
                    <div class="table-card-header">
                        <span class="table-card-title"><i class="bi bi-cart3"></i> Carrito</span>
                        <button class="btn btn-sm btn-outline-danger" onclick="limpiarCarrito()">
                            <i class="bi bi-trash"></i> Limpiar
                        </button>
                    </div>
                    <div id="carritoVacio" class="text-center py-5">
                        <i class="bi bi-cart-x fs-1 text-muted"></i>
                        <p class="mt-2 text-muted">Carrito vacío</p>
                    </div>
                    <div id="carritoContenido" style="display: none;">
                        <div id="carritoItems" class="p-2"></div>
                        <div class="p-3 border-top" style="border-color: #2d2f3e !important;">
                            <div class="d-flex justify-content-between mb-3">
                                <strong>Total:</strong>
                                <strong id="carritoTotal" class="text-money">Bs. 0.00</strong>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Cliente</label>
                                <select id="clienteId" class="form-select">
                                    <option value="">Cliente general</option>
                                    <?php foreach ($clientes as $c): ?>
                                        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?> - <?= htmlspecialchars($c['email']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tipo de pago</label>
                                <div class="d-flex gap-2 flex-wrap">
                                    <label class="btn btn-outline-success tipo-pago-label active">
                                        <input type="radio" name="tipoPago" value="efectivo" checked hidden> Efectivo
                                    </label>
                                    <label class="btn btn-outline-info tipo-pago-label">
                                        <input type="radio" name="tipoPago" value="qr" hidden> QR
                                    </label>
                                    <label class="btn btn-outline-primary tipo-pago-label">
                                        <input type="radio" name="tipoPago" value="transferencia" hidden> Transferencia
                                    </label>
                                    <label class="btn btn-outline-secondary tipo-pago-label">
                                        <input type="radio" name="tipoPago" value="tarjeta" hidden> Tarjeta
                                    </label>
                                </div>
                            </div>
                            <button class="btn btn-primary w-100 py-2" id="btnConfirmarVenta" type="button">
                                <i class="bi bi-check-lg"></i> Confirmar Venta
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Historial -->
    <div class="tab-pane fade" id="tabHistorial">
        <div class="table-card">
            <div class="table-card-header">
                <span class="table-card-title">Historial de Ventas</span>
            </div>
            <?php if (empty($ventas)): ?>
                <div class="empty-state">
                    <i class="bi bi-receipt"></i>
                    <p>No hay ventas registradas</p>
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>Vendedor</th>
                            <th>Total</th>
                            <th>Pago</th>
                            <th>Estado</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventas as $v): ?>
                        <tr>
                            <td><?= $v['id'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($v['fecha'])) ?></td>
                            <td><?= htmlspecialchars($v['cliente_nombre'] ?? 'General') ?></td>
                            <td><?= htmlspecialchars($v['vendedor_nombre']) ?></td>
                            <td class="text-money">Bs. <?= number_format($v['total'], 2) ?></td>
                            <td>
                                <span class="badge-status <?= $v['tipo_pago'] === 'qr' ? 'badge-qr' : 'badge-efectivo' ?>">
                                    <?= ucfirst($v['tipo_pago']) ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge-status <?= $v['estado'] === 'cancelado' ? 'badge-inactive' : 'badge-active' ?>">
                                    <?= ucfirst($v['estado']) ?>
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-outline-info" onclick="verDetalleVenta(<?= $v['id'] ?>)">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <?php if ($v['estado'] !== 'cancelado' && isAdminTienda()): ?>
                                <button class="btn btn-sm btn-outline-danger" onclick="anularVenta(<?= $v['id'] ?>)">
                                    <i class="bi bi-x-circle"></i>
                                </button>
                                <?php endif; ?>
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

<!-- Modal Detalle Venta -->
<div class="modal fade" id="modalDetalleVenta" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detalle de Venta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="detalleVentaBody">
                <div class="text-center py-4"><div class="spinner-border"></div></div>
            </div>
        </div>
    </div>
</div>

<script>
let carrito = [];

// Marcar tipo de pago seleccionado
document.addEventListener('DOMContentLoaded', function() {
    // Botón confirmar
    var btnConfirmar = document.getElementById('btnConfirmarVenta');
    if (btnConfirmar) {
        btnConfirmar.addEventListener('click', function(e) {
            e.preventDefault();
            confirmarVenta();
        });
    }
    
    // Estilo para botones de tipo de pago
    document.querySelectorAll('.tipo-pago-label').forEach(function(label) {
        label.addEventListener('click', function() {
            document.querySelectorAll('.tipo-pago-label').forEach(function(l) {
                l.classList.remove('active');
            });
            this.classList.add('active');
        });
    });
});

function agregarAlCarrito(id, nombre, precio, precioDocena, stock) {
    let tipo = 'unidad';
    let precioUnitario = parseFloat(precio);
    let cantidad = 1;
    
    if (precioDocena > 0 && stock >= 12) {
        tipo = confirm('¿Vender por docena? (12 unidades a Bs. ' + parseFloat(precioDocena).toFixed(2) + ')') ? 'docena' : 'unidad';
        if (tipo === 'docena') {
            precioUnitario = parseFloat(precioDocena) / 12;
            cantidad = 12;
        }
    }
    
    let item = {
        producto_id: id,
        nombre: nombre,
        cantidad: cantidad,
        precio: precioUnitario,
        tipo_unidad: tipo,
        subtotal: cantidad * precioUnitario
    };
    
    carrito.push(item);
    renderCarrito();
}

function renderCarrito() {
    const container = document.getElementById('carritoItems');
    const vacioDiv = document.getElementById('carritoVacio');
    const contenidoDiv = document.getElementById('carritoContenido');
    const totalSpan = document.getElementById('carritoTotal');
    
    if (carrito.length === 0) {
        vacioDiv.style.display = 'block';
        contenidoDiv.style.display = 'none';
        return;
    }
    
    vacioDiv.style.display = 'none';
    contenidoDiv.style.display = 'block';
    
    let html = '';
    let total = 0;
    
    carrito.forEach((item, index) => {
        total += item.subtotal;
        html += `
            <div class="carrito-item">
                <div>
                    <strong>${item.nombre}</strong>
                    <div class="small text-muted">${item.cantidad} × Bs. ${item.precio.toFixed(2)} (${item.tipo_unidad})</div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-money">Bs. ${item.subtotal.toFixed(2)}</span>
                    <button class="btn btn-sm btn-outline-danger" onclick="eliminarDelCarrito(${index})" type="button">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
    totalSpan.textContent = `Bs. ${total.toFixed(2)}`;
}

function eliminarDelCarrito(index) {
    carrito.splice(index, 1);
    renderCarrito();
}

function limpiarCarrito() {
    if (confirm('¿Limpiar todo el carrito?')) {
        carrito = [];
        renderCarrito();
    }
}

function confirmarVenta() {
    if (carrito.length === 0) {
        alert('El carrito está vacío');
        return;
    }
    
    let tipoPagoEl = document.querySelector('input[name="tipoPago"]:checked');
    if (!tipoPagoEl) {
        alert('Seleccione un tipo de pago');
        return;
    }
    
    let tipoPago = tipoPagoEl.value;
    let clienteId = document.getElementById('clienteId').value;
    let total = carrito.reduce((sum, i) => sum + i.subtotal, 0);
    
    if (!confirm(`¿Confirmar venta por Bs. ${total.toFixed(2)}?`)) return;
    
    let items = carrito.map(i => ({
        producto_id: i.producto_id,
        cantidad: i.cantidad,
        precio: i.precio,
        tipo_unidad: i.tipo_unidad,
        subtotal: i.subtotal
    }));
    
    let formData = new FormData();
    formData.append('items', JSON.stringify(items));
    formData.append('tipo_pago', tipoPago);
    if (clienteId) formData.append('cliente_id', clienteId);
    
    let btn = document.getElementById('btnConfirmarVenta');
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Procesando...';
    }
    
    fetch(BASE_URL + '/admin/ventas.php?ajax=1', {
        method: 'POST',
        body: formData
    })
    .then(function(response) {
        return response.text().then(function(text) {
            try {
                return JSON.parse(text);
            } catch(e) {
                console.error('Respuesta no es JSON:', text);
                throw new Error('El servidor devolvió una respuesta inválida');
            }
        });
    })
    .then(function(data) {
        if (data.success) {
            alert('✅ Venta registrada correctamente');
            window.location.reload();
        } else {
            alert('❌ Error: ' + (data.message || 'Error desconocido'));
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-lg"></i> Confirmar Venta';
            }
        }
    })
    .catch(function(err) {
        alert('Error: ' + err.message);
        console.error('Error:', err);
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-lg"></i> Confirmar Venta';
        }
    });
}

function verDetalleVenta(id) {
    document.getElementById('detalleVentaBody').innerHTML = '<div class="text-center py-4"><div class="spinner-border"></div></div>';
    new bootstrap.Modal(document.getElementById('modalDetalleVenta')).show();
    
    fetch(BASE_URL + '/admin/ventas.php?action=detalle&id=' + id)
        .then(r => r.json())
        .then(data => {
            if (data.error) {
                document.getElementById('detalleVentaBody').innerHTML = '<div class="alert alert-danger">' + data.error + '</div>';
                return;
            }
            let html = `
                <div class="mb-3">
                    <strong>Venta #${data.id || 'N/A'}</strong><br>
                    Fecha: ${data.fecha ? new Date(data.fecha).toLocaleString() : 'N/A'}<br>
                    Estado: ${data.estado || 'N/A'}<br>
                    Total: Bs. ${parseFloat(data.total || 0).toFixed(2)}
                </div>
                <hr>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead><tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            ${(data.detalle || []).map(d => `
                                <tr>
                                    <td>${d.producto_nombre || '-'}</td>
                                    <td>${d.cantidad || 0}</td>
                                    <td>Bs. ${parseFloat(d.precio || 0).toFixed(2)}</td>
                                    <td>Bs. ${parseFloat(d.subtotal || 0).toFixed(2)}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
            `;
            document.getElementById('detalleVentaBody').innerHTML = html;
        })
        .catch(err => {
            document.getElementById('detalleVentaBody').innerHTML = '<div class="alert alert-danger">Error al cargar detalles</div>';
        });
}

function anularVenta(id) {
    let motivo = prompt('Motivo de anulación:');
    if (!motivo) return;
    
    fetch(BASE_URL + '/admin/ventas.php?action=anular&id=' + id + '&motivo=' + encodeURIComponent(motivo), {
        method: 'POST'
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            alert('Venta anulada correctamente');
            location.reload();
        } else {
            alert('Error: ' + (data.message || 'Error al anular'));
        }
    })
    .catch(err => {
        alert('Error de conexión');
    });
}

// Búsqueda de productos
document.getElementById('buscarProducto')?.addEventListener('input', function(e) {
    let term = e.target.value.toLowerCase();
    let rows = document.querySelectorAll('#listaProductos .producto-item');
    rows.forEach(row => {
        let nombre = row.dataset.nombre?.toLowerCase() || '';
        row.style.display = nombre.includes(term) ? '' : 'none';
    });
});
</script>

<?php include __DIR__ . '/../views/partials/footer_admin.php'; ?>