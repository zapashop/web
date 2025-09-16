<?php
// admin/pedidos.php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/flash.php';

// --- Procesar POST (cambiar estado)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!verify_csrf_token($token)) {
        set_flash('error', 'Token CSRF inválido.');
        header('Location: pedidos.php');
        exit;
    }

    $action = $_POST['action'] ?? '';
    $pedido_id = intval($_POST['pedido_id'] ?? 0);
    $nuevo_estado = $_POST['estado'] ?? '';

    $estados_validos = ['pagado', 'pendiente', 'fallido'];

    if ($pedido_id <= 0 || !in_array($nuevo_estado, $estados_validos)) {
        set_flash('error', 'Datos inválidos.');
        header('Location: pedidos.php');
        exit;
    }

    try {
        $stmt = $pdo->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        $stmt->execute([$nuevo_estado, $pedido_id]);
        set_flash('success', 'Estado del pedido actualizado.');
    } catch (PDOException $e) {
        set_flash('error', 'Error al actualizar el pedido: ' . $e->getMessage());
    }

    header('Location: pedidos.php');
    exit;
}

// --- Búsqueda y paginación
$q = trim($_GET['q'] ?? '');
$estado_filtro = $_GET['estado'] ?? '';
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 10;
$offset = ($page - 1) * $perPage;

$where = [];
$params = [];
if ($q !== '') {
    $where[] = "(p.referencia LIKE ? OR u.nombre LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}
if ($estado_filtro !== '') {
    $where[] = "p.estado = ?";
    $params[] = $estado_filtro;
}
$whereSQL = $where ? "WHERE " . implode(" AND ", $where) : '';

// Total
$count = $pdo->prepare("SELECT COUNT(*) FROM pedidos p LEFT JOIN usuarios u ON p.usuario_id = u.id $whereSQL");
$count->execute($params);
$totalPedidos = (int)$count->fetchColumn();
$totalPages = max(1, ceil($totalPedidos / $perPage));

// Pedidos
$sql = "
    SELECT p.id, p.referencia, p.total, p.estado, p.fecha, u.nombre AS cliente
    FROM pedidos p
    LEFT JOIN usuarios u ON p.usuario_id = u.id
    $whereSQL
    ORDER BY p.fecha DESC
    LIMIT ? OFFSET ?
";
$stmt = $pdo->prepare($sql);
foreach ($params as $i => $val) {
    $stmt->bindValue($i+1, $val);
}
$stmt->bindValue(count($params)+1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(count($params)+2, $offset, PDO::PARAM_INT);
$stmt->execute();
$pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

// CSRF token y flash
$csrf = generate_csrf_token();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>📦 Pedidos - Admin</title>
<link rel="stylesheet" href="../css/style.css">
<style>
.card {padding:1.25rem;margin-top:1rem;background:white;border-radius:8px;box-shadow:0 2px 6px rgba(0,0,0,0.05);}
.admin-table {width:100%;border-collapse:collapse;}
.admin-table th,.admin-table td {padding:10px;border-bottom:1px solid #ddd;text-align:left;}
.admin-table th {background:#f0f2f5;}
.admin-table tr:nth-child(even){background:#f9f9f9;}
.admin-table tr:hover{background:#e6f0ff;}
.badge {padding:4px 8px;border-radius:12px;font-size:.8em;font-weight:bold;}
.badge-pagado {background:#d4edda;color:#155724;}
.badge-pendiente {background:#fff3cd;color:#856404;}
.badge-fallido {background:#f8d7da;color:#721c24;}
.btn {padding:5px 10px;border-radius:4px;text-decoration:none;color:white;margin-right:3px;}
.btn-success {background:#28a745;}
.btn-warning {background:#ffc107;color:#212529;}
.btn-danger {background:#dc3545;}
.pagination {margin-top:20px;text-align:center;}
.pagination a {padding:6px 12px;border:1px solid #ccc;margin:0 2px;border-radius:4px;text-decoration:none;background:white;}
.pagination a.active {background:#007bff;color:white;border-color:#007bff;}
.flash {padding:10px;background:#d4edda;color:#155724;border-radius:4px;margin-bottom:15px;}
</style>
</head>
<body>
<div class="admin-container">
<header class="admin-header">
    <h1>📦 Gestión de Pedidos</h1>
    <nav class="admin-nav">
        <a href="productos.php">📦 Productos</a>
        <a href="usuarios.php">👤 Usuarios</a>
        <a href="pedidos.php" class="active">📦 Pedidos</a>
        <a href="../index.php">🏠 Tienda</a>
        <a href="../inicio/logout.php">🚪 Cerrar Sesión</a>
    </nav>
</header>

<main class="admin-main">
<div class="admin-content container">

<?php if ($flash): ?>
    <div class="flash"><?php echo htmlspecialchars($flash['message']); ?></div>
<?php endif; ?>

<div class="card">
    <form method="get" class="search-form" style="display:flex;gap:0.5rem;margin-bottom:1rem;">
        <input type="search" name="q" placeholder="Buscar por referencia o cliente..." value="<?= htmlspecialchars($q) ?>" style="padding:.5rem;border-radius:8px;border:1px solid #ccc;">
        <select name="estado" style="padding:.5rem;border-radius:8px;border:1px solid #ccc;">
            <option value="">Todos</option>
            <option value="pagado" <?= $estado_filtro==='pagado'?'selected':'' ?>>Pagado</option>
            <option value="pendiente" <?= $estado_filtro==='pendiente'?'selected':'' ?>>Pendiente</option>
            <option value="fallido" <?= $estado_filtro==='fallido'?'selected':'' ?>>Fallido</option>
        </select>
        <button type="submit" class="btn btn-success">Buscar</button>
        <?php if ($q || $estado_filtro): ?><a href="pedidos.php" class="btn btn-warning">Limpiar</a><?php endif; ?>
    </form>

    <p>Mostrando <strong><?= count($pedidos) ?></strong> de <strong><?= $totalPedidos ?></strong> pedido(s)</p>

    <?php if (empty($pedidos)): ?>
        <div style="padding:1rem;text-align:center;color:#777;">❌ No hay pedidos registrados.</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Referencia</th>
                    <th>Cliente</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Fecha</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($pedidos as $p): ?>
                <tr>
                    <td><?= (int)$p['id'] ?></td>
                    <td><?= htmlspecialchars($p['referencia']) ?></td>
                    <td><?= htmlspecialchars($p['cliente'] ?? 'Invitado') ?></td>
                    <td>$<?= number_format($p['total'],2) ?></td>
                    <td>
                        <?php if ($p['estado']==='pagado'): ?>
                            <span class="badge badge-pagado">Pagado</span>
                        <?php elseif ($p['estado']==='pendiente'): ?>
                            <span class="badge badge-pendiente">Pendiente</span>
                        <?php else: ?>
                            <span class="badge badge-fallido">Fallido</span>
                        <?php endif; ?>
                    </td>
                    <td><?= htmlspecialchars($p['fecha']) ?></td>
                    <td>
                        <div style="display:flex;gap:0.3rem;flex-wrap:wrap;">
                            <a href="ver_pedido.php?id=<?= (int)$p['id'] ?>" class="btn btn-success">🔎 Ver</a>
                            <form method="post" style="display:inline-block;margin:0;" onsubmit="return confirm('¿Cambiar estado de este pedido?');">
                                <input type="hidden" name="csrf" value="<?= $csrf ?>">
                                <input type="hidden" name="pedido_id" value="<?= (int)$p['id'] ?>">
                                <select name="estado" style="padding:3px;border-radius:4px;">
                                    <option value="pagado" <?= $p['estado']==='pagado'?'selected':'' ?>>Pagado</option>
                                    <option value="pendiente" <?= $p['estado']==='pendiente'?'selected':'' ?>>Pendiente</option>
                                    <option value="fallido" <?= $p['estado']==='fallido'?'selected':'' ?>>Fallido</option>
                                </select>
                                <button type="submit" class="btn btn-primary btn-sm">Actualizar</button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php for ($i=1;$i<=$totalPages;$i++): ?>
                <a href="?q=<?= urlencode($q) ?>&estado=<?= urlencode($estado_filtro) ?>&page=<?= $i ?>" class="<?= $i==$page?'active':'' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
    <?php endif; ?>
</div>
</div>
</main>
</div>
</body>
</html>
