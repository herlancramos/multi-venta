<?php
// controllers/ProductoController.php
require_once __DIR__ . '/../models/Producto.php';
require_once __DIR__ . '/../models/ProductoImagen.php';
require_once __DIR__ . '/../models/LoteInventario.php';
require_once __DIR__ . '/../config/auth.php';

class ProductoController {
    private $model;
    private $imagenModel;
    private $loteModel;

    public function __construct() {
        $this->model = new Producto();
        $this->imagenModel = new ProductoImagen();
        $this->loteModel = new LoteInventario();
    }

    public function getAll($soloActivos = false, $categoriaId = null, $tiendaId = null) {
        return $this->model->getAll($soloActivos, $categoriaId, $tiendaId);
    }

    public function findById($id) {
        $producto = $this->model->findById($id);
        if ($producto) {
            $producto['imagenes'] = $this->imagenModel->getByProducto($id);
            $producto['lotes'] = $this->loteModel->getByProducto($id);
        }
        return $producto;
    }

    public function search($termino, $tiendaId = null) {
        return $this->model->search($termino, $tiendaId);
    }

    public function create($data, $files = null) {
        $tiendaId = $data['tienda_id'] ?? currentTiendaId();
        $nombre = trim(sanitize($data['nombre'] ?? ''));
        $slug = $this->generarSlug($nombre);
        $descripcion = trim($data['descripcion'] ?? '');
        $categoriaId = intval($data['categoria_id'] ?? 0);
        $precioCompra = floatval($data['precio_compra'] ?? 0);
        $precioVenta = floatval($data['precio_venta'] ?? 0);
        $precioDocena = floatval($data['precio_docena'] ?? 0);
        $stockDocenas = intval($data['stock_docenas'] ?? 0);
        $stockUnidades = intval($data['stock_unidades'] ?? 0);
        $unidadesPorDocena = intval($data['unidades_por_docena'] ?? 12);
        $stockMinimo = intval($data['stock_minimo'] ?? 5);
        $estado = intval($data['estado'] ?? 1);
        
        $stock = ($stockDocenas * $unidadesPorDocena) + $stockUnidades;
        
        if (!$nombre) return ['success' => false, 'message' => 'El nombre es obligatorio'];
        if (!$categoriaId) return ['success' => false, 'message' => 'La categoría es obligatoria'];
        if ($precioVenta <= 0) return ['success' => false, 'message' => 'El precio de venta debe ser mayor a 0'];
        
        $productoData = [
            'tienda_id' => $tiendaId,
            'categoria_id' => $categoriaId,
            'nombre' => $nombre,
            'slug' => $slug,
            'descripcion' => $descripcion,
            'precio_compra' => $precioCompra,
            'precio_venta' => $precioVenta,
            'precio_docena' => $precioDocena,
            'stock' => $stock,
            'stock_docenas' => $stockDocenas,
            'stock_unidades' => $stockUnidades,
            'unidades_por_docena' => $unidadesPorDocena,
            'stock_minimo' => $stockMinimo,
            'estado' => $estado
        ];
        
        $productoId = $this->model->create($productoData);
        
        if ($productoId && $stock > 0) {
            $this->loteModel->create($productoId, $stock, $precioCompra, date('Y-m-d'), 'Lote inicial');
        }
        
        if ($productoId && $files && !empty($files['imagenes']['name'][0])) {
            $this->subirImagenes($productoId, $files['imagenes']);
        }
        
        return $productoId ? ['success' => true, 'message' => 'Producto creado correctamente', 'id' => $productoId]
                           : ['success' => false, 'message' => 'Error al crear el producto'];
    }

    public function update($id, $data, $files = null) {
        $nombre = trim(sanitize($data['nombre'] ?? ''));
        $slug = $this->generarSlug($nombre);
        $descripcion = trim($data['descripcion'] ?? '');
        $categoriaId = intval($data['categoria_id'] ?? 0);
        $precioCompra = floatval($data['precio_compra'] ?? 0);
        $precioVenta = floatval($data['precio_venta'] ?? 0);
        $precioDocena = floatval($data['precio_docena'] ?? 0);
        $stockDocenas = intval($data['stock_docenas'] ?? 0);
        $stockUnidades = intval($data['stock_unidades'] ?? 0);
        $unidadesPorDocena = intval($data['unidades_por_docena'] ?? 12);
        $stockMinimo = intval($data['stock_minimo'] ?? 5);
        $estado = intval($data['estado'] ?? 1);
        
        if (!$nombre) return ['success' => false, 'message' => 'El nombre es obligatorio'];
        if (!$categoriaId) return ['success' => false, 'message' => 'La categoría es obligatoria'];
        if ($precioVenta <= 0) return ['success' => false, 'message' => 'El precio de venta debe ser mayor a 0'];
        
        $productoData = [
            'categoria_id' => $categoriaId,
            'nombre' => $nombre,
            'slug' => $slug,
            'descripcion' => $descripcion,
            'precio_compra' => $precioCompra,
            'precio_venta' => $precioVenta,
            'precio_docena' => $precioDocena,
            'stock_docenas' => $stockDocenas,
            'stock_unidades' => $stockUnidades,
            'unidades_por_docena' => $unidadesPorDocena,
            'stock_minimo' => $stockMinimo,
            'estado' => $estado
        ];
        
        $ok = $this->model->update($id, $productoData);
        
        if ($files && !empty($files['imagenes']['name'][0])) {
            $this->subirImagenes($id, $files['imagenes']);
        }
        
        return $ok ? ['success' => true, 'message' => 'Producto actualizado correctamente']
                   : ['success' => false, 'message' => 'Error al actualizar'];
    }

    public function delete($id) {
        $ok = $this->model->delete($id);
        return $ok ? ['success' => true, 'message' => 'Producto eliminado correctamente']
                   : ['success' => false, 'message' => 'Error al eliminar'];
    }

    public function updateStock($id, $cantidad) {
        $ok = $this->model->updateStock($id, $cantidad);
        return $ok ? ['success' => true, 'message' => 'Stock actualizado']
                   : ['success' => false, 'message' => 'Error al actualizar stock'];
    }

    public function deleteImagen($imagenId) {
        $ok = $this->imagenModel->delete($imagenId);
        return $ok ? ['success' => true, 'message' => 'Imagen eliminada']
                   : ['success' => false, 'message' => 'Error al eliminar imagen'];
    }

    public function getStats($tiendaId = null) {
        return $this->model->getStats($tiendaId);
    }

    private function subirImagenes($productoId, $files) {
        $dir = UPLOAD_DIR . 'productos/';
        if (!is_dir($dir)) mkdir($dir, 0777, true);
        
        $orden = $this->imagenModel->countByProducto($productoId);
        
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] !== UPLOAD_ERR_OK) continue;
            
            $ext = strtolower(pathinfo($files['name'][$i], PATHINFO_EXTENSION));
            $nombre = 'prod_' . $productoId . '_' . uniqid() . '.' . $ext;
            $ruta = $dir . $nombre;
            
            if (move_uploaded_file($files['tmp_name'][$i], $ruta)) {
                $this->imagenModel->create($productoId, $nombre, $orden++);
            }
        }
    }

    private function generarSlug($texto) {
        $texto = strtolower(trim($texto));
        $texto = preg_replace('/[^a-z0-9-]/', '-', $texto);
        $texto = preg_replace('/-+/', '-', $texto);
        return trim($texto, '-');
    }
}
?>