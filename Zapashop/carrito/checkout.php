<?php
session_start();
require_once "../config/database.php";

if (empty($_SESSION['carrito'])) {
    header("Location: carrito.php");
    exit();
}

// Calcular total
$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}
$amountInCents = intval($total * 100);

// Referencia única
$reference = "ZAPASHOP_" . time();

// Guardar en tabla pedidos
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare("INSERT INTO pedidos (usuario_id, referencia, total, estado) VALUES (?, ?, ?, 'pendiente')");
    $stmt->execute([$_SESSION['usuario_id'] ?? null, $reference, $total]);
    $pedido_id = $pdo->lastInsertId();

    foreach ($_SESSION['carrito'] as $item) {
        $stmtItem = $pdo->prepare("INSERT INTO pedido_items (pedido_id, producto_id, nombre, precio, cantidad) 
                                   VALUES (?, ?, ?, ?, ?)");
        $stmtItem->execute([
            $pedido_id,
            $item['producto_id'],
            $item['nombre'],
            $item['precio'],
            $item['cantidad']
        ]);
    }

    $pdo->commit();
} catch (PDOException $e) {
    $pdo->rollBack();
    die("Error al registrar el pedido: " . $e->getMessage());
}

// 🔑 Llave pública de Wompi
$public_key = "PUB_TEST_TU_LLAVE_PUBLICA"; 
$redirect_url = "http://localhost/Zapashop/carrito/confirmacion.php?ref=" . urlencode($reference);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Procesando Pago - ZapaShop</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="container" style="text-align: center; padding: 50px;">
        <h1>💳 Redirigiendo a PSE...</h1>
        <p>Por favor espera, estamos enviándote a la pasarela de pagos segura de Wompi.</p>

        <form id="wompi-form" action="https://checkout.wompi.co/p/" method="GET">
            <!-- Llave pública de pruebas o producción -->
            <input type="hidden" name="public-key" value="<?php echo $public_key; ?>">

            <!-- Monto total en centavos -->
            <input type="hidden" name="amount-in-cents" value="<?php echo $amountInCents; ?>">

            <!-- Moneda -->
            <input type="hidden" name="currency" value="COP">

            <!-- Referencia del pedido -->
            <input type="hidden" name="reference" value="<?php echo htmlspecialchars($reference); ?>">

            <!-- Página de retorno -->
            <input type="hidden" name="redirect-url" value="<?php echo $redirect_url; ?>">

            <button type="submit" class="btn btn-primary">Pagar con PSE</button>
        </form>

        <script>
            // Auto-enviar el formulario después de 1 segundo
            setTimeout(() => document.getElementById('wompi-form').submit(), 1000);
        </script>
    </div>
</body>
</html>

