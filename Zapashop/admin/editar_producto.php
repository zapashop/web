<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once '../config/database.php';

$success = '';
$error = '';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: productos.php?error=id_invalido");
    exit();
}

$id = intval($_GET['id']);

// Obtener datos actuales del producto
$stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$producto) {
    header("Location: productos.php?error=no_encontrado");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $descripcion = htmlspecialchars(trim($_POST['descripcion']));
    $precio = floatval($_POST['precio']);
    $marca = htmlspecialchars(trim($_POST['marca']));
    $stock = intval($_POST['stock']);
    $destacado = isset($_POST['destacado']) ? 1 : 0;

    // Procesar imagen (si se sube una nueva)
    $imagen = $producto['imagen']; // Mantener la actual por defecto
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../img/productos/';
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . basename($_FILES['imagen']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetPath)) {
            $imagen = 'img/productos/' . $fileName;
        } else {
            $error = "Error al subir la nueva imagen.";
        }
    }

    if (empty($nombre) || $precio <= 0) {
        $error = "El nombre y precio son obligatorios y el precio debe ser mayor a 0";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE productos 
                                   SET nombre=?, descripcion=?, precio=?, marca=?, stock=?, imagen=?, destacado=? 
                                   WHERE id=?");
            $stmt->execute([$nombre, $descripcion, $precio, $marca, $stock, $imagen, $destacado, $id]);

            $success = "Producto actualizado correctamente";
        } catch(PDOException $e) {
            $error = "Error al actualizar producto: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - ZapaShop</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" type="image/x-icon" href="../img/logo.jpg">
</head>
<body>
<header>
    <div class="header-main">
        <div class="container">
            <div class="header-content">
                <a href="../index.php" class="logo">
                    <div class="logo-icon">👟</div>
                    <div class="logo-text">
                        Zapa<span class="highlight">Shop</span> <span style="font-size: 0.75rem; color: var(--gray-500);">Admin</span>
                    </div>
                </a>
                
                <nav class="main-nav">
                    <a href="../index.php" class="nav-link">Tienda</a>
                    <a href="productos.php" class="nav-link">Productos</a>
                    <a href="usuarios.php" class="nav-link">Usuarios</a>
                    <a href="pedidos.php" class="nav-link">Pedidos</a>
                </nav>
                
                <div class="header-actions">
                    <div class="user-menu">
                        <span class="btn btn-ghost btn-sm">
                            Admin: <?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Usuario'); ?>
                        </span>
                        <a href="productos.php" class="btn btn-outline btn-sm">
                            Ver Productos
                        </a>
                        <a href="../inicio/logout.php" class="btn btn-danger btn-sm">
                            Cerrar Sesión
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="hero" style="min-height: 40vh; padding: var(--space-2xl) 0;">
    <div class="container">
        <div class="hero-content" style="grid-template-columns: 1fr; text-align: center;">
            <div class="hero-text">
                <h1>Editar Producto</h1>
                <p class="hero-subtitle">
                    Modifica la información del producto seleccionado
                </p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!empty($error)): ?>
            <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success)): ?>
            <div class="success-message">✅ <?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>

        <div class="form-container">
            <!-- IMPORTANTE: enctype -->
            <form method="POST" class="producto-form" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="nombre">Nombre del Producto *</label>
                        <input type="text" id="nombre" name="nombre" 
                               value="<?php echo htmlspecialchars($producto['nombre']); ?>" 
                               required>
                    </div>
                    
                    <div class="form-group">
                        <label for="precio">Precio *</label>
                        <input type="number" id="precio" name="precio" step="0.01" min="0.01" 
                               value="<?php echo htmlspecialchars($producto['precio']); ?>" 
                               required>
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="marca">Marca</label>
                        <input type="text" id="marca" name="marca" 
                               value="<?php echo htmlspecialchars($producto['marca']); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="stock">Stock General</label>
                        <input type="number" id="stock" name="stock" min="0" 
                               value="<?php echo htmlspecialchars($producto['stock']); ?>">
                    </div>
                </div>

                <div class="form-group">
                    <label for="imagen">Imagen del Producto</label>
                    <input type="file" id="imagen" name="imagen" accept="image/*">
                    <?php if (!empty($producto['imagen'])): ?>
                        <p>Imagen actual:</p>
                        <img src="../<?php echo htmlspecialchars($producto['imagen']); ?>" alt="Imagen actual" style="max-width: 150px; border-radius: 8px; margin-top: 5px;">
                    <?php endif; ?>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>
                    <textarea id="descripcion" name="descripcion"><?php echo htmlspecialchars($producto['descripcion']); ?></textarea>
                </div>

                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: var(--space-sm);">
                        <input type="checkbox" id="destacado" name="destacado" value="1"
                        <?php echo ($producto['destacado'] == 1) ? 'checked' : ''; ?>>
                        Producto destacado
                    </label>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Actualizar Producto</button>
                    <a href="productos.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h4>ZapaShop Admin</h4>
                <p>Panel de administración para gestionar tu tienda de calzado premium.</p>
            </div>
            
            <div class="footer-section">
                <h4>Enlaces Rápidos</h4>
                <ul>
                    <li><a href="../index.php">Ver Tienda</a></li>
                    <li><a href="productos.php">Gestionar Productos</a></li>
                    <li><a href="usuarios.php">Gestionar Usuarios</a></li>
                    <li><a href="pedidos.php">Ver Pedidos</a></li>
                </ul>
            </div>
            
            <div class="footer-section">
                <h4>Soporte</h4>
                <ul>
                    <li>📧 admin@zapashop.com</li>
                    <li>📞 +57 320 706 3401</li>
                    <li>🕒 Soporte 24/7</li>
                </ul>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; 2025 ZapaShop Admin Panel. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>
</body>
</html>
