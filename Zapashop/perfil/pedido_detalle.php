<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../inicio/login.php");
    exit;
}

$pedido_id = intval($_GET['id']);
$user_id = $_SESSION['usuario_id'];

$stmt = $pdo->prepare("SELECT * FROM pedidos WHERE id = ? AND usuario_id = ?");
$stmt->execute([$pedido_id, $user_id]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$pedido) {
    die("⚠️ Pedido no encontrado.");
}

$items_stmt = $pdo->prepare("SELECT nombre, precio, cantidad FROM pedido_items WHERE pedido_id = ?");
$items_stmt->execute([$pedido_id]);
$items = $items_stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle Pedido - ZapaShop</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <div class="header-main">
            <div class="container">
                <div class="header-content">
                    <a href="../index.php" class="logo">👟 Zapa<span class="highlight">Shop</span></a>
                    <nav class="main-nav">
                        <a href="../productos.php" class="nav-link">Catálogo</a>
                        <a href="../index.php#footer" class="nav-link">Ayuda</a>
                    </nav>
                    <div class="header-actions">
                        <a href="../perfil/perfil.php" class="btn btn-outline btn-sm">👤 Mi Perfil</a>
                        <a href="../inicio/logout.php" class="btn btn-danger btn-sm">🚪 Salir</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="container">
        <h2>📦 Detalle del Pedido <?php echo $pedido['referencia']; ?></h2>
        <p><b>Fecha:</b> <?php echo $pedido['fecha']; ?></p>
        <p><b>Total:</b> $<?php echo number_format($pedido['total'], 2); ?></p>
        <p><b>Estado:</b> <?php echo ucfirst($pedido['estado']); ?></p>

        <h3>Productos</h3>
        <ul>
            <?php foreach ($items as $item): ?>
                <li>
                    <?php echo $item['nombre']; ?> — 
                    $<?php echo number_format($item['precio'], 2); ?> × 
                    <?php echo $item['cantidad']; ?>
                </li>
            <?php endforeach; ?>
        </ul>

        <a href="perfil.php" class="btn btn-primary">⬅️ Volver al perfil</a>
    </main>
</body>
</html>
