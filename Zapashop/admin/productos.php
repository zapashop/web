<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

require_once '../config/database.php';

$success = $_GET['success'] ?? '';
$error = $_GET['error'] ?? '';

try {
    $stmt = $pdo->query("SELECT * FROM productos ORDER BY id DESC");
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error al cargar productos: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - ZapaShop Admin</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Estilos extra para tabla */
        .table-container {
            overflow-x: auto;
            margin-top: var(--space-lg);
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }
        .table th, .table td {
            padding: var(--space-sm) var(--space-md);
            text-align: center;
            border-bottom: 1px solid var(--gray-200);
        }
        .table th {
            background: var(--gray-100);
            font-weight: bold;
            color: var(--gray-700);
        }
        .table tr:hover {
            background: var(--gray-50);
        }
        .table img {
            max-width: 60px;
            border-radius: var(--radius-md);
        }
        .actions {
            display: flex;
            gap: var(--space-sm);
            justify-content: center;
        }
        .filters {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: var(--space-lg);
            margin-bottom: var(--space-md);
            flex-wrap: wrap;
            gap: var(--space-sm);
        }
        .filters input, .filters select {
            padding: var(--space-sm);
            border: 1px solid var(--gray-300);
            border-radius: var(--radius-md);
            min-width: 200px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="header-main">
            <div class="container">
                <div class="header-content">
                    <a href="../index.php" class="logo">
                        <div class="logo-icon">👟</div>
                        <div class="logo-text">
                            Zapa<span class="highlight">Shop</span> 
                            <span style="font-size: 0.75rem; color: var(--gray-500);">Admin</span>
                        </div>
                    </a>
                    
                    <nav class="main-nav">
                        <a href="../index.php" class="nav-link">Tienda</a>
                        <a href="productos.php" class="nav-link active">Productos</a>
                        <a href="usuarios.php" class="nav-link">Usuarios</a>
                        <a href="pedidos.php" class="nav-link">Pedidos</a>
                    </nav>

                    <div class="header-actions">
                        <div class="user-menu">
                            <span class="btn btn-ghost btn-sm">
                                Admin: <?php echo htmlspecialchars($_SESSION['usuario_nombre'] ?? 'Usuario'); ?>
                            </span>
                            <a href="../inicio/logout.php" class="btn btn-danger btn-sm">
                                Cerrar Sesión
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="hero" style="min-height: 25vh; padding: var(--space-xl) 0;">
        <div class="container" style="text-align: center;">
            <h1>Gestión de Productos</h1>
            <p class="hero-subtitle">Administra y organiza tu catálogo de calzado</p>
            <a href="agregar_producto.php" class="btn btn-primary" style="margin-top: var(--space-md);">
                ➕ Agregar Nuevo Producto
            </a>
        </div>
    </section>

    <!-- Contenido principal -->
    <section class="section">
        <div class="container">
            <?php if (!empty($error)): ?>
                <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success">✅ <?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <!-- Filtros -->
            <div class="filters">
                <input type="text" id="searchInput" placeholder="Buscar producto...">
                <select id="brandFilter">
                    <option value="">Todas las marcas</option>
                    <option value="Nike">Nike</option>
                    <option value="Adidas">Adidas</option>
                    <option value="Puma">Puma</option>
                    <option value="Converse">Converse</option>
                    <option value="Vans">Vans</option>
                </select>
            </div>

            <!-- Tabla de productos -->
            <div class="table-container">
                <table class="table" id="productosTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Imagen</th>
                            <th>Nombre</th>
                            <th>Marca</th>
                            <th>Precio</th>
                            <th>Stock</th>
                            <th>Destacado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($productos)): ?>
                            <?php foreach ($productos as $p): ?>
                                <tr>
                                    <td><?php echo $p['id']; ?></td>
                                    <td>
                                        <?php if (!empty($p['imagen'])): ?>
                                            <img src="../<?php echo htmlspecialchars($p['imagen']); ?>" 
                                                 alt="<?php echo htmlspecialchars($p['nombre']); ?>">
                                        <?php else: ?>
                                            <span style="color: gray;">Sin imagen</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($p['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($p['marca']); ?></td>
                                    <td>$<?php echo number_format($p['precio'], 2); ?></td>
                                    <td><?php echo $p['stock']; ?></td>
                                    <td><?php echo ($p['destacado']) ? "⭐ Sí" : "—"; ?></td>
                                    <td>
                                        <div class="actions">
                                            <a href="editar_producto.php?id=<?php echo $p['id']; ?>" class="btn btn-outline btn-sm">✏️</a>
                                            <a href="eliminar_producto.php?id=<?php echo $p['id']; ?>" class="btn btn-danger btn-sm"
                                               onclick="return confirm('¿Seguro que deseas eliminar este producto?')">🗑️</a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align: center; color: gray;">
                                    No hay productos registrados.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2025 ZapaShop Admin. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script>
        // Buscador y filtro
        document.addEventListener("DOMContentLoaded", function () {
            const searchInput = document.getElementById("searchInput");
            const brandFilter = document.getElementById("brandFilter");
            const table = document.getElementById("productosTable").getElementsByTagName("tbody")[0];

            function filterTable() {
                const searchText = searchInput.value.toLowerCase();
                const brand = brandFilter.value.toLowerCase();
                const rows = table.getElementsByTagName("tr");

                for (let row of rows) {
                    const cells = row.getElementsByTagName("td");
                    if (cells.length > 0) {
                        const nombre = cells[2].textContent.toLowerCase();
                        const marca = cells[3].textContent.toLowerCase();

                        if ((nombre.includes(searchText) || marca.includes(searchText)) &&
                            (brand === "" || marca === brand)) {
                            row.style.display = "";
                        } else {
                            row.style.display = "none";
                        }
                    }
                }
            }

            searchInput.addEventListener("input", filterTable);
            brandFilter.addEventListener("change", filterTable);
        });
    </script>
</body>
</html>
