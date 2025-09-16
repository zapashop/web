<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once '../config/database.php';

$producto_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($producto_id <= 0) {
    header("Location: productos.php");
    exit();
}



$producto_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($producto_id <= 0) {
    header("Location: productos.php");
    exit();
}

try {
    
    $stmt = $pdo->prepare("SELECT nombre FROM productos WHERE id = ?");
    $stmt->execute([$producto_id]);
    $producto = $stmt->fetch();
    
    if (!$producto) {
        header("Location: productos.php?error=producto_no_encontrado");
        exit();
    }
    
    
    $stmt = $pdo->prepare("DELETE FROM productos WHERE id = ?");
    $stmt->execute([$producto_id]);
    
    header("Location: productos.php?success=producto_eliminado");
    exit();
    
} catch(PDOException $e) {
    header("Location: productos.php?error=error_eliminar");
    exit();
}
?>
