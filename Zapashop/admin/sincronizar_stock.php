<?php
// admin/sincronizar_stock.php
session_start();
require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../config/database.php';

try {
    // Consulta para sincronizar
    $sql = "
        UPDATE productos p
        JOIN (
            SELECT producto_id, SUM(stock) AS total_stock
            FROM producto_tallas
            GROUP BY producto_id
        ) t ON p.id = t.producto_id
        SET p.stock = t.total_stock
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $_SESSION['success'] = "✅ Stock sincronizado correctamente.";
} catch (PDOException $e) {
    $_SESSION['error'] = "⚠️ Error al sincronizar: " . $e->getMessage();
}

// Redirigir de vuelta a la gestión de productos
header("Location: productos.php");
exit();
