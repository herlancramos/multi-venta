<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../models/Venta.php';

echo "<pre>";

$ventaModel = new Venta();

$items = [
    [
        'producto_id' => 1,
        'cantidad' => 1,
        'precio' => 100,
        'tipo_unidad' => 'unidad',
        'subtotal' => 100
    ]
];

echo "Probando crear venta...\n";

try {
    $ventaId = $ventaModel->create(1, 3, null, 100, 0, 'efectivo', $items);
    echo "✅ Venta creada! ID: $ventaId\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    echo "Archivo: " . $e->getFile() . ":" . $e->getLine() . "\n";
}

echo "</pre>";
?>