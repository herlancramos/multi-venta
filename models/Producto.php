<?php
// models/Producto.php
require_once __DIR__ . '/../config/database.php';

class Producto {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getAll($soloActivos = false, $categoriaId = null, $tiendaId = null) {
        $where = [];
        if ($soloActivos) $where[] = "p.estado = 1";
        if ($categoriaId) $where[] = "p.categoria_id = " . intval($categoriaId);
        if ($tiendaId) $where[] = "p.tienda_id = " . intval($tiendaId);
        
        $sql = "SELECT p.*, c.nombre AS categoria_nombre,
                (SELECT ruta_imagen FROM producto_imagenes WHERE producto_id = p.id ORDER BY orden ASC LIMIT 1) AS imagen_principal
                FROM productos p 
                LEFT JOIN categorias c ON c.id = p.categoria_id";
        if (!empty($where)) $sql .= " WHERE " . implode(" AND ", $where);
        $sql .= " ORDER BY p.fecha_creacion DESC";
        
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function findById($id) {
        $stmt = $this->db->prepare("SELECT p.*, c.nombre AS categoria_nombre
                                    FROM productos p 
                                    LEFT JOIN categorias c ON c.id = p.categoria_id 
                                    WHERE p.id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($data) {
        $conn = $this->db->getConnection();
        
        // Limpiar y convertir valores
        $tiendaId = intval($data['tienda_id'] ?? 0);
        $categoriaId = intval($data['categoria_id'] ?? 0);
        $nombre = $conn->real_escape_string($data['nombre'] ?? '');
        $slug = $conn->real_escape_string($data['slug'] ?? '');
        $descripcion = $conn->real_escape_string($data['descripcion'] ?? '');
        $precioCompra = floatval($data['precio_compra'] ?? 0);
        $precioVenta = floatval($data['precio_venta'] ?? 0);
        $precioDocena = floatval($data['precio_docena'] ?? 0);
        $stock = intval($data['stock'] ?? 0);
        $stockDocenas = intval($data['stock_docenas'] ?? 0);
        $stockUnidades = intval($data['stock_unidades'] ?? 0);
        $unidadesPorDocena = intval($data['unidades_por_docena'] ?? 12);
        $stockMinimo = intval($data['stock_minimo'] ?? 5);
        $estado = intval($data['estado'] ?? 1);
        
        // ✅ CORREGIDO: SQL directo sin bind_param
        $sql = "INSERT INTO productos 
                (tienda_id, categoria_id, nombre, slug, descripcion, 
                 precio_compra, precio_venta, precio_docena, 
                 stock, stock_docenas, stock_unidades, 
                 unidades_por_docena, stock_minimo, estado) 
                VALUES 
                ($tiendaId, $categoriaId, '$nombre', '$slug', '$descripcion',
                 $precioCompra, $precioVenta, $precioDocena,
                 $stock, $stockDocenas, $stockUnidades,
                 $unidadesPorDocena, $stockMinimo, $estado)";
        
        if (!$conn->query($sql)) {
            return false;
        }
        
        return $conn->insert_id;
    }

    public function update($id, $data) {
        $conn = $this->db->getConnection();
        
        $id = intval($id);
        $categoriaId = intval($data['categoria_id'] ?? 0);
        $nombre = $conn->real_escape_string($data['nombre'] ?? '');
        $slug = $conn->real_escape_string($data['slug'] ?? '');
        $descripcion = $conn->real_escape_string($data['descripcion'] ?? '');
        $precioCompra = floatval($data['precio_compra'] ?? 0);
        $precioVenta = floatval($data['precio_venta'] ?? 0);
        $precioDocena = floatval($data['precio_docena'] ?? 0);
        $stockDocenas = intval($data['stock_docenas'] ?? 0);
        $stockUnidades = intval($data['stock_unidades'] ?? 0);
        $unidadesPorDocena = intval($data['unidades_por_docena'] ?? 12);
        $stockMinimo = intval($data['stock_minimo'] ?? 5);
        $estado = intval($data['estado'] ?? 1);
        
        $stock = ($stockDocenas * $unidadesPorDocena) + $stockUnidades;
        
        // ✅ CORREGIDO: SQL directo sin bind_param
        $sql = "UPDATE productos SET 
                categoria_id = $categoriaId,
                nombre = '$nombre',
                slug = '$slug',
                descripcion = '$descripcion',
                precio_compra = $precioCompra,
                precio_venta = $precioVenta,
                precio_docena = $precioDocena,
                stock = $stock,
                stock_docenas = $stockDocenas,
                stock_unidades = $stockUnidades,
                unidades_por_docena = $unidadesPorDocena,
                stock_minimo = $stockMinimo,
                estado = $estado
                WHERE id = $id";
        
        return $conn->query($sql);
    }

    public function updateStock($id, $cantidad) {
        $stmt = $this->db->prepare("UPDATE productos SET stock = stock + ? WHERE id = ?");
        $stmt->bind_param("ii", $cantidad, $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function getImagenes($productoId) {
        $stmt = $this->db->prepare("SELECT * FROM producto_imagenes WHERE producto_id = ? ORDER BY orden ASC");
        $stmt->bind_param("i", $productoId);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function addImagen($productoId, $ruta, $orden) {
        $stmt = $this->db->prepare("INSERT INTO producto_imagenes (producto_id, ruta_imagen, orden) VALUES (?, ?, ?)");
        $stmt->bind_param("isi", $productoId, $ruta, $orden);
        return $stmt->execute();
    }

    public function deleteImagen($imagenId) {
        $stmt = $this->db->prepare("DELETE FROM producto_imagenes WHERE id = ?");
        $stmt->bind_param("i", $imagenId);
        return $stmt->execute();
    }

    public function search($termino, $tiendaId = null) {
        $term = "%" . $this->db->escape($termino) . "%";
        $sql = "SELECT p.*, c.nombre AS categoria_nombre,
                (SELECT ruta_imagen FROM producto_imagenes WHERE producto_id = p.id ORDER BY orden ASC LIMIT 1) AS imagen_principal
                FROM productos p 
                LEFT JOIN categorias c ON c.id = p.categoria_id 
                WHERE p.estado = 1 AND (p.nombre LIKE '$term' OR p.descripcion LIKE '$term')";
        if ($tiendaId) $sql .= " AND p.tienda_id = " . intval($tiendaId);
        $sql .= " ORDER BY p.nombre ASC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getStats($tiendaId = null) {
        $where = $tiendaId ? "WHERE tienda_id = " . intval($tiendaId) : "";
        $result = $this->db->query("SELECT 
                                    COUNT(*) AS total,
                                    SUM(CASE WHEN estado=1 THEN 1 ELSE 0 END) AS activos,
                                    SUM(CASE WHEN stock <= stock_minimo AND stock > 0 THEN 1 ELSE 0 END) AS stock_critico,
                                    SUM(CASE WHEN stock = 0 AND estado=1 THEN 1 ELSE 0 END) AS sin_stock
                                    FROM productos $where");
        return $result ? $result->fetch_assoc() : ['total'=>0, 'activos'=>0, 'stock_critico'=>0, 'sin_stock'=>0];
    }

    public function getTopVendidos($limit = 10, $tiendaId = null, $desde = null, $hasta = null) {
        $sql = "SELECT 
                    p.id, 
                    p.nombre, 
                    COALESCE(SUM(vd.cantidad), 0) AS total_unidades,
                    COALESCE(SUM(vd.subtotal), 0) AS total_ingresos
                FROM productos p
                LEFT JOIN venta_detalle vd ON vd.producto_id = p.id
                LEFT JOIN ventas v ON v.id = vd.venta_id AND v.estado != 'cancelado'";
        
        $where = [];
        if ($desde) $where[] = "DATE(v.fecha) >= '" . $this->db->escape($desde) . "'";
        if ($hasta) $where[] = "DATE(v.fecha) <= '" . $this->db->escape($hasta) . "'";
        if ($tiendaId) $where[] = "p.tienda_id = " . intval($tiendaId);
        
        if (!empty($where)) $sql .= " WHERE " . implode(" AND ", $where);
        
        $sql .= " GROUP BY p.id, p.nombre ORDER BY total_unidades DESC LIMIT " . intval($limit);
        
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getInventarioValorizado($tiendaId = null) {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre,
                (p.stock_docenas * p.unidades_por_docena + p.stock_unidades) AS stock_total,
                (p.stock * p.precio_compra) AS valor_compra,
                (p.stock * p.precio_venta) AS valor_venta
                FROM productos p
                LEFT JOIN categorias c ON c.id = p.categoria_id
                WHERE p.estado = 1";
        if ($tiendaId) $sql .= " AND p.tienda_id = " . intval($tiendaId);
        $sql .= " ORDER BY p.nombre ASC";
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getGananciasPorProducto($desde = null, $hasta = null, $tiendaId = null) {
        $sql = "SELECT p.id, p.nombre, c.nombre AS categoria,
                SUM(vd.cantidad) AS unidades_vendidas,
                SUM(vd.subtotal) AS ingresos,
                SUM(p.precio_compra * vd.cantidad) AS costo,
                SUM(vd.subtotal - (p.precio_compra * vd.cantidad)) AS ganancia
                FROM venta_detalle vd
                JOIN ventas v ON v.id = vd.venta_id AND v.estado != 'cancelado'
                JOIN productos p ON p.id = vd.producto_id
                LEFT JOIN categorias c ON c.id = p.categoria_id";
        
        $where = [];
        if ($desde) $where[] = "DATE(v.fecha) >= '" . $this->db->escape($desde) . "'";
        if ($hasta) $where[] = "DATE(v.fecha) <= '" . $this->db->escape($hasta) . "'";
        if ($tiendaId) $where[] = "p.tienda_id = " . intval($tiendaId);
        
        if (!empty($where)) $sql .= " WHERE " . implode(" AND ", $where);
        
        $sql .= " GROUP BY p.id, p.nombre, c.nombre ORDER BY ganancia DESC";
        
        $result = $this->db->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }
}
?>