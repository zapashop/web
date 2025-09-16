<?php
session_start();
require_once "../config/database.php";

// 🔑 Llave pública de Wompi (usa la de pruebas primero)
define("WOMPI_PUBLIC_KEY", "pub_test_tu_llave_aqui");

if (isset($_GET['id']) && isset($_GET['ref'])) {
    $wompi_id = $_GET['id'];
    $referencia = $_GET['ref'];

    // 1. Consultar la API de Wompi para validar estado
    $url = "https://production.wompi.co/v1/transactions/" . urlencode($wompi_id);
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $data = json_decode($response, true);

    if (isset($data['data']['status'])) {
        $estado = $data['data']['status']; // approved, declined, pending...

        if ($estado === "APPROVED") {
            // ✅ Marcar pedido como pagado
            $stmt = $pdo->prepare("UPDATE pedidos SET estado = 'pagado', wompi_id = ? WHERE referencia = ?");
            $stmt->execute([$wompi_id, $referencia]);

            echo "<h1>✅ Pago exitoso</h1>";
            echo "<p>ID de transacción Wompi: " . htmlspecialchars($wompi_id) . "</p>";
            echo "<p>Referencia del pedido: " . htmlspecialchars($referencia) . "</p>";

            // Vaciar carrito
            unset($_SESSION['carrito']);
        } elseif ($estado === "PENDING") {
            echo "<h1>⌛ Pago pendiente</h1>";
            echo "<p>Estamos esperando la confirmación de tu banco.</p>";
        } else {
            echo "<h1>❌ Pago rechazado</h1>";
            echo "<p>Tu banco no aprobó la transacción.</p>";
        }
    } else {
        echo "<h1>⚠️ Error al consultar el pago</h1>";
        echo "<pre>" . htmlspecialchars($response) . "</pre>";
    }
} else {
    echo "<h1>⚠️ Transacción inválida</h1>";
}
?>
