<?php
session_start();
require_once '../config/database.php';
require_once '../includes/auth.php';
require_login(); // Asegura que el usuario esté logueado

// Verifica si el usuario está logueado
$usuario_id = $_SESSION['usuario_id'] ?? null;
if (!$usuario_id) {
    header("Location: ../login.php");
    exit;
}

// Consulta todos los pedidos del usuario
$pedidos_stmt = $pdo->prepare("
    SELECT p.id, p.referencia, p.total, p.estado, p.fecha,
           COUNT(pi.id) as total_items
    FROM pedidos p
    LEFT JOIN pedido_items pi ON p.id = pi.pedido_id
    WHERE p.usuario_id = ?
    GROUP BY p.id
    ORDER BY p.fecha DESC
");
$pedidos_stmt->execute([$usuario_id]);
$pedidos = $pedidos_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial Completo de Pedidos</title>
    <link rel="stylesheet" href="../assets/css/estilos.css"> <!-- Ajusta la ruta a tu CSS -->
</head>
<body>
    <header>
        <h1>Historial Completo de Pedidos</h1>
        <a href="../perfil/perfil.php" class="btn-volver">Volver al Perfil</a>
    </header>

    <main>
        <?php if (empty($pedidos)): ?>
            <p>No tienes pedidos registrados.</p>
        <?php else: ?>
            <div class="pedidos-container">
                <?php foreach ($pedidos as $pedido): ?>
                    <div class="pedido-card">
                        <h2>Referencia: <?php echo htmlspecialchars($pedido['referencia']); ?></h2>
                        <p><strong>Fecha:</strong> <?php echo htmlspecialchars($pedido['fecha']); ?></p>
                        <p><strong>Estado:</strong> <?php echo htmlspecialchars($pedido['estado']); ?></p>
                        <p><strong>Total:</strong> $<?php echo number_format($pedido['total'], 2); ?></p>
                        <p><strong>Items:</strong> <?php echo htmlspecialchars($pedido['total_items']); ?></p>
                        <a href="detalle_pedido.php?id=<?php echo $pedido['id']; ?>" class="btn-detalle">Ver Detalle</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0; padding: 0;
            background: #f9f9f9;
        }
        header {
            background: #333; color: #fff;
            padding: 15px;
            display: flex; justify-content: space-between; align-items: center;
        }
        header h1 { margin: 0; font-size: 20px; }
        .btn-volver {
            color: #fff; text-decoration: none;
            background: #555; padding: 8px 12px; border-radius: 5px;
        }
        .pedidos-container {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px; padding: 20px;
        }
        .pedido-card {
            background: #fff;
            padding: 15px; border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .pedido-card h2 { margin-top: 0; color: #333; }
        .btn-detalle {
            display: inline-block;
            margin-top: 10px;
            background: #007bff; color: #fff;
            padding: 8px 12px; border-radius: 5px;
            text-decoration: none;
        }
        .btn-detalle:hover { background: #0056b3; }
    </style>
</body>
</html>
