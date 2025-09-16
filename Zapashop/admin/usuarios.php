<?php
// admin/usuarios.php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/csrf.php';
require_once __DIR__ . '/../includes/flash.php';

// --- Procesar POST (acciones: toggle / delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!verify_csrf_token($token)) {
        set_flash('error', 'Token CSRF inválido.');
        header('Location: usuarios.php');
        exit;
    }

    $action = $_POST['action'] ?? '';
    $user_id = intval($_POST['user_id'] ?? 0);

    if ($user_id <= 0) {
        set_flash('error', 'Usuario inválido.');
        header('Location: usuarios.php');
        exit;
    }

    // No permitir que un admin se borre o se desactive a sí mismo
    $me = $_SESSION['usuario_id'] ?? 0;
    if ($user_id === (int)$me && in_array($action,['delete','toggle'])) {
        set_flash('error', 'No puedes eliminar o desactivar tu propia cuenta.');
        header('Location: usuarios.php');
        exit;
    }

    try {
        if ($action === 'toggle') {
            $stmt = $pdo->prepare("UPDATE usuarios SET activo = 1 - activo WHERE id = ?");
            $stmt->execute([$user_id]);
            set_flash('success', 'Estado del usuario actualizado.');
        } elseif ($action === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = ?");
            $stmt->execute([$user_id]);
            set_flash('success', 'Usuario eliminado correctamente.');
        }
    } catch (PDOException $e) {
        set_flash('error', 'Error al procesar la acción: ' . $e->getMessage());
    }

    header('Location: usuarios.php');
    exit;
}

// --- Búsqueda y paginación
$q = trim($_GET['q'] ?? '');
$page = max(1, intval($_GET['page'] ?? 1));
$perPage = 15;
$offset = ($page - 1) * $perPage;

$where = "WHERE 1=1";
$params = [];

if ($q !== '') {
    $where .= " AND (nombre LIKE ? OR email LIKE ?)";
    $params[] = "%$q%";
    $params[] = "%$q%";
}

// total (filtrado)
$countSql = "SELECT COUNT(*) AS total FROM usuarios $where";
$stmtCount = $pdo->prepare($countSql);
$stmtCount->execute($params);
$total = (int)$stmtCount->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));

// fetch rows
$sql = "SELECT id, nombre, email, fecha_registro, rol, activo FROM usuarios $where ORDER BY fecha_registro DESC LIMIT ? OFFSET ?";
$stmt = $pdo->prepare($sql);

// bindear los parámetros del WHERE (si existen) como parámetros posicionales
$idx = 1;
foreach ($params as $p) {
    $stmt->bindValue($idx, $p);
    $idx++;
}

// bindear limit y offset explícitamente como enteros
$stmt->bindValue($idx++, (int)$perPage, PDO::PARAM_INT);
$stmt->bindValue($idx++, (int)$offset, PDO::PARAM_INT);

// ejecutar
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// CSRF token y flash
$csrf = generate_csrf_token();
$flash = get_flash();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Usuarios - Admin</title>
<link rel="stylesheet" href="../css/style.css">
<style>
/* Pequeños ajustes visuales para la tabla de admin (usa variables y clases del style.css) */
.header-row { display:flex; justify-content:space-between; align-items:center; gap:1rem; margin-bottom:1rem; }
.search-actions { display:flex; gap:0.5rem; align-items:center; }
.table-actions { display:flex; gap:0.5rem; flex-wrap:wrap; }
.admin-table td.actions { white-space:nowrap; }
.btn-sm { padding: 0.25rem 0.6rem; font-size:0.85rem; border-radius:8px; }
.alert { margin-bottom: 1rem; }
@media (max-width:900px) {
  .admin-table th, .admin-table td { padding: 0.6rem 0.75rem; font-size:0.9rem; }
}
</style>
</head>
<body>
<div class="admin-container">
    <header class="admin-header">
        <div class="container" style="display:flex;justify-content:space-between;align-items:center;">
            <div>
                <h1 class="section-title" style="margin:0;">🧑‍💼 Gestión de Usuarios</h1>
                <p class="section-subtitle" style="margin:0; font-size:0.95rem; color:var(--gray-600);">Administra las cuentas registradas en el sistema</p>
            </div>
            <nav class="admin-nav" aria-label="Navegación admin">
                <a href="productos.php" class="<?php echo ($_SERVER['PHP_SELF']??'') === '/admin/productos.php' ? 'active' : ''; ?>">📦 Productos</a>
                <a href="usuarios.php" class="active">👤 Usuarios</a>
                <a href="../index.php">🏠 Tienda</a>
                <a href="../inicio/logout.php">🚪 Cerrar Sesión</a>
            </nav>
        </div>
    </header>

    <main class="admin-main">
        <div class="admin-content container">

            <?php if ($flash): ?>
                <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?>">
                    <?php echo htmlspecialchars($flash['message']); ?>
                </div>
            <?php endif; ?>

            <div class="card" style="padding:1.25rem; margin-bottom:1rem;">
                <div class="header-row">
                    <div style="display:flex;flex-direction:column;">
                        <h2 class="section-title" style="margin:0;font-size:1.25rem;">Lista de Usuarios</h2>
                        <small class="section-subtitle" style="margin-top:4px;">Buscar, filtrar y gestionar cuentas</small>
                    </div>

                    <form method="get" class="search-form" role="search" style="display:flex;align-items:center;gap:0.5rem;">
                        <input type="search" name="q" placeholder="Buscar por nombre o email..." value="<?php echo htmlspecialchars($q); ?>" style="padding:.5rem .75rem; border-radius:8px; border:1px solid var(--gray-300);">
                        <button type="submit" class="btn btn-primary btn-sm">Buscar</button>
                        <a href="usuarios.php" class="btn btn-outline btn-sm" style="text-decoration:none;display:inline-flex;align-items:center;">Limpiar</a>
                    </form>
                </div>

                <p style="margin-top:.75rem;margin-bottom:.5rem;color:var(--gray-600);">
                    Mostrando <strong><?php echo count($usuarios); ?></strong> de <strong><?php echo $total; ?></strong> usuario(s)
                </p>

                <div class="table-responsive" style="overflow:auto;">
                    <table class="admin-table" aria-describedby="usuarios-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Rol</th>
                                <th>Registrado</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (empty($usuarios)): ?>
                            <tr><td colspan="7" style="padding:1rem;text-align:center;">No se encontraron usuarios.</td></tr>
                        <?php else: ?>
                            <?php foreach ($usuarios as $u): ?>
                                <tr>
                                    <td><?php echo (int)$u['id']; ?></td>
                                    <td><?php echo htmlspecialchars($u['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($u['email']); ?></td>
                                    <td><?php echo htmlspecialchars($u['rol']); ?></td>
                                    <td><?php echo htmlspecialchars($u['fecha_registro']); ?></td>
                                    <td><?php echo $u['activo'] ? '<span style="color:var(--success);font-weight:700;">Activo</span>' : '<span style="color:var(--danger);font-weight:700;">Bloqueado</span>'; ?></td>
                                    <td class="actions">
                                        <div class="table-actions">
                                            <a href="ver_usuario.php?id=<?php echo (int)$u['id']; ?>" class="btn btn-outline btn-sm" style="text-decoration:none;">Ver</a>

                                            <form method="post" style="display:inline-block;margin:0;" onsubmit="return confirmToggle(event, this);">
                                                <input type="hidden" name="csrf" value="<?php echo $csrf; ?>">
                                                <input type="hidden" name="user_id" value="<?php echo (int)$u['id']; ?>">
                                                <input type="hidden" name="action" value="toggle">
                                                <button type="submit" class="btn btn-primary btn-sm" <?php if ($u['id'] == $_SESSION['usuario_id']) echo 'disabled'; ?>>
                                                    <?php echo $u['activo'] ? 'Bloquear' : 'Activar'; ?>
                                                </button>
                                            </form>

                                            <form method="post" style="display:inline-block;margin:0;" class="form-delete">
                                                <input type="hidden" name="csrf" value="<?php echo $csrf; ?>">
                                                <input type="hidden" name="user_id" value="<?php echo (int)$u['id']; ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <button type="submit" class="btn btn-danger btn-sm" <?php if ($u['id'] == $_SESSION['usuario_id']) echo 'disabled'; ?>>
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <div class="pagination" style="margin-top:1rem;">
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <?php
                            $qs = '?q=' . urlencode($q) . '&page=' . $p;
                        ?>
                        <a class="<?php echo $p==$page ? 'active' : ''; ?>" href="<?php echo htmlspecialchars($qs); ?>" style="margin-right:.35rem; padding:.4rem .6rem; border-radius:8px; text-decoration:none; <?php echo $p==$page ? 'background:var(--primary); color:var(--white);' : 'background:var(--gray-100); color:var(--gray-700);'; ?>">
                            <?php echo $p; ?>
                        </a>
                    <?php endfor; ?>
                </div>
            </div>

        </div>
    </main>
</div>

<script>
/* Confirmaciones seguras */
document.addEventListener('DOMContentLoaded', function(){
    document.querySelectorAll('.form-delete').forEach(function(form){
        form.addEventListener('submit', function(e){
            if (!confirm('¿Seguro que deseas eliminar este usuario? Esta acción es irreversible.')) {
                e.preventDefault();
            }
        });
    });
});

/* Evita confirm doble en toggle si usas confirmToggle */
function confirmToggle(e, form) {
    // Si el botón está deshabilitado, evitar envío
    var btn = form.querySelector('button[type="submit"]');
    if (btn && btn.disabled) return false;
    // Confirmar solo al bloquear (si el texto es 'Bloquear')
    if (btn && btn.textContent.trim().toLowerCase().includes('bloquear')) {
        return confirm('¿Seguro que deseas bloquear este usuario?');
    }
    return true;
}
</script>
</body>
</html>
