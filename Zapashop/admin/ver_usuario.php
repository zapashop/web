<?php
// admin/ver_usuario.php
require_once __DIR__ . '/../includes/auth.php';
require_admin();
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    header('Location: usuarios.php');
    exit;
}

try {
    $stmt = $pdo->prepare("SELECT id, nombre, email, rol, activo, fecha_registro, telefono, direccion, ciudad, fecha_nacimiento 
                           FROM usuarios WHERE id = ?");
    $stmt->execute([$id]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$u) {
        header('Location: usuarios.php');
        exit;
    }
} catch (PDOException $e) {
    header('Location: usuarios.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Perfil de Usuario</title>
  <link rel="stylesheet" href="../css/admin.css">
  <style>
    body {
      background: #f4f6f9;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 900px;
      margin: 30px auto;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      overflow: hidden;
    }
    .header {
      background: #3498db;
      color: #fff;
      padding: 20px;
      text-align: center;
    }
    .header h1 {
      margin: 0;
      font-size: 1.8rem;
    }
    .profile-card {
      display: flex;
      flex-wrap: wrap;
      padding: 20px;
    }
    .profile-image {
      flex: 1 1 200px;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 20px;
    }
    .profile-image img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      background: #ddd;
      object-fit: cover;
    }
    .profile-info {
      flex: 2 1 400px;
      padding: 20px;
    }
    .profile-info h2 {
      margin-top: 0;
      color: #2c3e50;
    }
    .profile-info p {
      margin: 8px 0;
      color: #555;
    }
    .estado {
      padding: 5px 10px;
      border-radius: 8px;
      font-size: 0.9rem;
      color: #fff;
      display: inline-block;
    }
    .activo { background: #27ae60; }
    .bloqueado { background: #c0392b; }
    .actions {
      text-align: center;
      padding: 20px;
      background: #f9f9f9;
    }
    .btn {
      display: inline-block;
      margin: 5px;
      padding: 10px 18px;
      border: none;
      border-radius: 6px;
      text-decoration: none;
      font-weight: bold;
      cursor: pointer;
      transition: background 0.2s;
    }
    .btn-primary { background: #3498db; color: #fff; }
    .btn-primary:hover { background: #2980b9; }
    .btn-warning { background: #f39c12; color: #fff; }
    .btn-warning:hover { background: #d68910; }
    .btn-danger { background: #e74c3c; color: #fff; }
    .btn-danger:hover { background: #c0392b; }
  </style>
</head>
<body>

<div class="container">
  <div class="header">
    <h1>👤 Perfil de Usuario</h1>
  </div>

  <div class="profile-card">
    <div class="profile-image">
      <img src="../img/avatar.png" alt="Avatar">
    </div>
    <div class="profile-info">
      <h2><?= htmlspecialchars($u['nombre']); ?> 
        <span class="estado <?= $u['activo'] ? 'activo' : 'bloqueado'; ?>">
          <?= $u['activo'] ? 'Activo' : 'Bloqueado'; ?>
        </span>
      </h2>
      <p><strong>Email:</strong> <?= htmlspecialchars($u['email']); ?></p>
      <p><strong>Rol:</strong> <?= htmlspecialchars($u['rol']); ?></p>
      <p><strong>Teléfono:</strong> <?= htmlspecialchars($u['telefono'] ?? '—'); ?></p>
      <p><strong>Dirección:</strong> <?= htmlspecialchars($u['direccion'] ?? '—'); ?></p>
      <p><strong>Ciudad:</strong> <?= htmlspecialchars($u['ciudad'] ?? '—'); ?></p>
      <p><strong>Fecha de nacimiento:</strong> <?= htmlspecialchars($u['fecha_nacimiento'] ?? '—'); ?></p>
      <p><strong>Registrado el:</strong> <?= htmlspecialchars($u['fecha_registro']); ?></p>
    </div>
  </div>

  <div class="actions">
    <a href="usuarios.php" class="btn btn-primary">◀ Volver</a>

    <form method="post" action="usuarios.php" style="display:inline;">
      <input type="hidden" name="csrf" value="<?= generate_csrf_token(); ?>">
      <input type="hidden" name="user_id" value="<?= (int)$u['id']; ?>">
      <input type="hidden" name="action" value="toggle">
      <button type="submit" class="btn btn-warning">
        <?= $u['activo'] ? 'Bloquear' : 'Activar'; ?>
      </button>
    </form>

    <form method="post" action="usuarios.php" style="display:inline;" onsubmit="return confirm('¿Eliminar este usuario?');">
      <input type="hidden" name="csrf" value="<?= generate_csrf_token(); ?>">
      <input type="hidden" name="user_id" value="<?= (int)$u['id']; ?>">
      <input type="hidden" name="action" value="delete">
      <button type="submit" class="btn btn-danger">Eliminar</button>
    </form>
  </div>
</div>

</body>
</html>
