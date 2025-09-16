<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once '../config/database.php';

$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $descripcion = htmlspecialchars(trim($_POST['descripcion']));
    $precio = floatval($_POST['precio']);
    $marca = htmlspecialchars(trim($_POST['marca']));
    $stock = intval($_POST['stock']);
    $destacado = isset($_POST['destacado']) ? 1 : 0;

    // Procesar imagen
    $imagen = '';
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../img/productos/'; // Carpeta de destino
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileName = time() . '_' . basename($_FILES['imagen']['name']);
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetPath)) {
            $imagen = 'img/productos/' . $fileName; // Ruta relativa que se guarda en BD
        } else {
            $error = "Error al subir la imagen.";
        }
    }

    if (empty($nombre) || $precio <= 0) {
        $error = "El nombre y precio son obligatorios y el precio debe ser mayor a 0";
    } else {
        try {
            // Insertar en productos
            $stmt = $pdo->prepare("INSERT INTO productos (nombre, descripcion, precio, marca, stock, imagen, destacado) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $descripcion, $precio, $marca, $stock, $imagen, $destacado]);
            $producto_id = $pdo->lastInsertId();

            // Guardar tallas asociadas
            if (!empty($_POST['tallas'])) {
                $stmtTalla = $pdo->prepare("INSERT INTO producto_tallas (producto_id, talla, stock) VALUES (?, ?, ?)");
                foreach ($_POST['tallas'] as $i => $talla) {
                    $stockTalla = intval($_POST['stocks'][$i] ?? 0);
                    if ($talla !== '') {
                        $stmtTalla->execute([$producto_id, $talla, $stockTalla]);
                    }
                }
            }

            $success = "Producto agregado exitosamente";

            // Resetear valores
            $nombre = $descripcion = $marca = '';
            $precio = $stock = 0;

        } catch(PDOException $e) {
            $error = "Error al agregar producto: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Producto - ZapaShop</title>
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
                    <h1>Agregar Nuevo Producto</h1>
                    <p class="hero-subtitle">
                        Completa la información del producto para agregarlo al catálogo
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if (!empty($success)): ?>
                <div class="success-message">
                    ✅ <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <div class="form-container">
                <!-- IMPORTANTE: enctype para subir archivos -->
                <form method="POST" class="producto-form" enctype="multipart/form-data">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="nombre">Nombre del Producto *</label>
                            <input type="text" id="nombre" name="nombre" 
                                   value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>" 
                                   required placeholder="Ej: Zapatillas Nike Air Max">
                        </div>
                        
                        <div class="form-group">
                            <label for="precio">Precio *</label>
                            <input type="number" id="precio" name="precio" step="0.01" min="0.01" 
                                   value="<?php echo isset($precio) ? $precio : ''; ?>" 
                                   required placeholder="0.00">
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="marca">Marca</label>
                            <input type="text" id="marca" name="marca" 
                                   value="<?php echo isset($marca) ? htmlspecialchars($marca) : ''; ?>" 
                                   placeholder="Ej: Nike, Adidas, Puma">
                        </div>
                        
                        <div class="form-group">
                            <label for="stock">Stock General</label>
                            <input type="number" id="stock" name="stock" min="0" 
                                   value="<?php echo isset($stock) ? $stock : '0'; ?>" 
                                   placeholder="0">
                        </div>
                    </div>

                    <!-- Sección de tallas dinámicas -->
                    <div class="form-group">
                        <label>Tallas disponibles</label>
                        <div id="tallas-container" style="display: flex; flex-direction: column; gap: var(--space-sm); margin-bottom: var(--space-md);">
                            <div style="display: flex; gap: var(--space-sm); align-items: center;">
                                <input type="number" name="tallas[]" placeholder="Talla (ej: 38)" style="flex: 1; padding: var(--space-sm); border: 1px solid var(--gray-300); border-radius: var(--radius-md);">
                                <input type="number" name="stocks[]" placeholder="Stock talla" style="flex: 1; padding: var(--space-sm); border: 1px solid var(--gray-300); border-radius: var(--radius-md);">
                                <button type="button" class="btn btn-danger btn-sm" onclick="eliminarTalla(this)">Eliminar</button>
                            </div>
                        </div>
                        <button type="button" onclick="agregarTalla()" class="btn btn-outline">Agregar otra talla</button>
                    </div>
                    
                    <div class="form-group">
                        <label for="imagen">Imagen del Producto</label>
                        <input type="file" id="imagen" name="imagen" accept="image/*" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="descripcion">Descripción</label>
                        <textarea id="descripcion" name="descripcion" 
                                  placeholder="Descripción detallada del producto..."><?php echo isset($descripcion) ? htmlspecialchars($descripcion) : ''; ?></textarea>
                    </div>

                    <div class="form-group">
                        <label style="display: flex; align-items: center; gap: var(--space-sm);">
                            <input type="checkbox" id="destacado" name="destacado" value="1"
                            <?php echo (isset($destacado) && $destacado == 1) ? 'checked' : ''; ?>>
                            Producto destacado
                        </label>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Guardar Producto</button>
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
                    <h4>Acciones Rápidas</h4>
                    <ul>
                        <li><a href="agregar_producto.php">Agregar Producto</a></li>
                        <li><a href="../productos.php">Ver Catálogo</a></li>
                        <li><a href="../carrito/carrito.php">Ver Carrito</a></li>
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

    <script>
    function agregarTalla() {
        const container = document.getElementById('tallas-container');
        const row = document.createElement('div');
        row.style.cssText = 'display: flex; gap: var(--space-sm); align-items: center;';
        row.innerHTML = `
            <input type="number" name="tallas[]" placeholder="Talla (ej: 39)" style="flex: 1; padding: var(--space-sm); border: 1px solid var(--gray-300); border-radius: var(--radius-md);">
            <input type="number" name="stocks[]" placeholder="Stock talla" style="flex: 1; padding: var(--space-sm); border: 1px solid var(--gray-300); border-radius: var(--radius-md);">
            <button type="button" class="btn btn-danger btn-sm" onclick="eliminarTalla(this)">Eliminar</button>
        `;
        container.appendChild(row);
    }

    function eliminarTalla(button) {
        const row = button.parentNode;
        row.remove();
    }

    document.addEventListener('DOMContentLoaded', function() {
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const nombre = document.getElementById('nombre').value.trim();
            const precio = parseFloat(document.getElementById('precio').value);
            
            if (nombre.length < 2) {
                e.preventDefault();
                alert('El nombre del producto debe tener al menos 2 caracteres');
                return;
            }
            
            if (precio <= 0) {
                e.preventDefault();
                alert('El precio debe ser mayor a 0');
                return;
            }
            
            const button = this.querySelector('button[type="submit"]');
            button.textContent = 'Guardando...';
            button.disabled = true;
        });
    });
    </script>
</body>
</html>
