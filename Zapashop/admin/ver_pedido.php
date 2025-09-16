<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/flash.php';

$pedido_id = intval($_GET['id'] ?? 0);
if ($pedido_id <= 0) {
    header('Location: pedidos.php');
    exit;
}

// Obtener información del pedido y cliente
$stmt = $pdo->prepare("
    SELECT p.*, u.nombre AS cliente, u.email AS cliente_email
    FROM pedidos p
    LEFT JOIN usuarios u ON p.usuario_id = u.id
    WHERE p.id = ?
");
$stmt->execute([$pedido_id]);
$pedido = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$pedido) die("Pedido no encontrado.");

// Obtener productos del pedido
$stmtItems = $pdo->prepare("
    SELECT i.*, p.nombre AS producto_original
    FROM pedido_items i
    LEFT JOIN productos p ON i.producto_id = p.id
    WHERE i.pedido_id = ?
");
$stmtItems->execute([$pedido_id]);
$items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

// Procesar actualización de estado
$csrf = generate_csrf_token();
$flash = get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    $nuevo_estado = $_POST['estado'] ?? '';
    $estados_validos = ['pagado','pendiente','fallido'];
    if (verify_csrf_token($token) && in_array($nuevo_estado, $estados_validos)) {
        $stmt = $pdo->prepare("UPDATE pedidos SET estado=? WHERE id=?");
        $stmt->execute([$nuevo_estado, $pedido_id]);
        set_flash('success','Estado del pedido actualizado.');
        header("Location: ver_pedido.php?id=$pedido_id");
        exit;
    } else {
        set_flash('error','Token inválido o estado incorrecto.');
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Pedido #<?= (int)$pedido['id'] ?></title>
<link rel="stylesheet" href="../css/admin.css">
<style>
body {background:#f4f6f9; font-family:Arial,sans-serif; margin:0; padding:0;}
.container {max-width:900px; margin:30px auto; background:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1);}
.header {background:#3498db; color:#fff; padding:20px; text-align:center;}
.header h1 {margin:0;}
.card {padding:20px; border-bottom:1px solid #eee;}
.estado {padding:5px 10px; border-radius:8px; font-size:.9rem; color:#fff; display:inline-block;}
.pagado {background:#27ae60;}
.pendiente {background:#f39c12;}
.fallido {background:#e74c3c;}
.btn {display:inline-block; margin:5px; padding:10px 18px; border:none; border-radius:6px; text-decoration:none; font-weight:bold; cursor:pointer;}
.btn-primary {background:#3498db;color:#fff;}
.btn-warning {background:#f39c12;color:#fff;}
.table {width:100%;border-collapse:collapse;margin-top:15px;}
.table th,.table td {padding:10px;border:1px solid #ddd;text-align:left;}
.table th {background:#f0f2f5;}
.flash {padding:10px;background:#d4edda;color:#155724;border-radius:4px;margin-bottom:15px;}
</style>
</head>
<body>

<div class="container">
  <div class="header">
    <h1>📦 Pedido #<?= (int)$pedido['id'] ?></h1>
  </div>

  <?php if($flash): ?>
    <div class="flash"><?= htmlspecialchars($flash['message']) ?></div>
  <?php endif; ?>

  <div class="card">
    <h2>Datos del Pedido</h2>
    <p><strong>Referencia:</strong> <?= htmlspecialchars($pedido['referencia']) ?></p>
    <p><strong>Cliente:</strong> <?= htmlspecialchars($pedido['cliente'] ?? 'Invitado') ?> (<?= htmlspecialchars($pedido['cliente_email'] ?? '-') ?>)</p>
    <p><strong>Total:</strong> $<?= number_format($pedido['total'],2) ?></p>
    <p><strong>Fecha:</strong> <?= htmlspecialchars($pedido['fecha']) ?></p>
    <p><strong>Estado:</strong> <span class="estado <?= $pedido['estado'] ?>"><?= ucfirst($pedido['estado']) ?></span></p>

    <form method="post">
      <input type="hidden" name="csrf" value="<?= $csrf ?>">
      <label for="estado-select">Actualizar estado:</label>
      <select name="estado" id="estado-select">
        <option value="pagado" <?= $pedido['estado']=='pagado'?'selected':'' ?>>Pagado</option>
        <option value="pendiente" <?= $pedido['estado']=='pendiente'?'selected':'' ?>>Pendiente</option>
        <option value="fallido" <?= $pedido['estado']=='fallido'?'selected':'' ?>>Fallido</option>
      </select>
      <button type="submit" class="btn btn-warning">Actualizar</button>
    </form>
  </div>

  <div class="card">
    <h2>Productos del Pedido</h2>
    <?php if(empty($items)): ?>
      <p>No se encontraron productos.</p>
    <?php else: ?>
      <table class="table">
        <thead>
          <tr>
            <th>Producto</th>
            <th>Precio</th>
            <th>Cantidad</th>
            <th>Subtotal</th>
          </tr>
        </thead>
        <tbody>
        <?php foreach($items as $item): ?>
          <tr>
            <td><?= htmlspecialchars($item['nombre']) ?></td>
            <td>$<?= number_format($item['precio'],2) ?></td>
            <td><?= (int)$item['cantidad'] ?></td>
            <td>$<?= number_format($item['precio']*$item['cantidad'],2) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <div class="card" style="text-align:center;">
    <a href="pedidos.php" class="btn btn-primary">◀ Volver</a>
  </div>
</div>

</body>
</html>
