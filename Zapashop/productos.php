<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}
$carrito_count = count($_SESSION['carrito']);

$filtro_busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';
$filtro_marca = isset($_GET['marca']) ? trim($_GET['marca']) : '';
$filtro_precio_min = isset($_GET['precio_min']) && $_GET['precio_min'] !== '' ? floatval($_GET['precio_min']) : null;
$filtro_precio_max = isset($_GET['precio_max']) && $_GET['precio_max'] !== '' ? floatval($_GET['precio_max']) : null;
$orden = isset($_GET['orden']) ? $_GET['orden'] : 'recientes';

$sql = "SELECT * FROM productos WHERE stock > 0";
$params = [];

if (!empty($filtro_busqueda)) {
    $sql .= " AND (nombre LIKE ? OR descripcion LIKE ? OR marca LIKE ?)";
    $params[] = "%$filtro_busqueda%";
    $params[] = "%$filtro_busqueda%";
    $params[] = "%$filtro_busqueda%";
}

if (!empty($filtro_marca)) {
    $sql .= " AND marca = ?";
    $params[] = $filtro_marca;
}

if ($filtro_precio_min !== null) {
    $sql .= " AND precio >= ?";
    $params[] = $filtro_precio_min;
}

if ($filtro_precio_max !== null) {
    $sql .= " AND precio <= ?";
    $params[] = $filtro_precio_max;
}

switch ($orden) {
    case 'precio_asc':
        $sql .= " ORDER BY precio ASC";
        break;
    case 'precio_desc':
        $sql .= " ORDER BY precio DESC";
        break;
    case 'nombre':
        $sql .= " ORDER BY nombre ASC";
        break;
    case 'marca':
        $sql .= " ORDER BY marca ASC, nombre ASC";
        break;
    default:
        $sql .= " ORDER BY fecha_creacion DESC";
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $productos = $stmt->fetchAll();
    
    $stmt_marcas = $pdo->query("SELECT DISTINCT marca FROM productos WHERE marca IS NOT NULL AND marca != '' AND stock > 0 ORDER BY marca");
    $marcas_disponibles = $stmt_marcas->fetchAll(PDO::FETCH_COLUMN);
    
} catch(PDOException $e) {
    $productos = [];
    $marcas_disponibles = [];
    $error_db = "Error al cargar productos: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catálogo - ZapaShop</title>
    <meta name="description" content="Explora nuestra colección completa de zapatillas premium. Filtra por marca, precio y encuentra tu calzado perfecto.">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/x-icon" href="img/logo.jpg">
</head>
<body>
    <!-- Updated header with consistent navigation -->
    <header>
        <div class="header-main">
            <div class="container">
                <div class="header-content">
                    <a href="index.php" class="logo">
                        <div class="logo-icon">👟</div>
                        <div class="logo-text">
                            Zapa<span class="highlight">Shop</span>
                        </div>
                    </a>
                    
                    <nav class="main-nav">
                        <a href="index.php" class="nav-link">Inicio</a>
                        <a href="productos.php" class="nav-link active">Catálogo</a>
                        <a href="index.php#features" class="nav-link">Servicios</a>
                        <a href="index.php#footer" class="nav-link">Contacto</a>
                    </nav>
                    
                    <div class="header-actions">
                        <div class="user-menu">
                            <?php if (isset($_SESSION['usuario_id'])): ?>
                                <span class="btn btn-ghost btn-sm">
                                    Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                                </span>
                                <a href="perfil/perfil.php" class="btn btn-ghost btn-sm">
                                    Mi Perfil
                                </a>
                                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                                    <a href="admin/productos.php" class="btn btn-ghost btn-sm">
                                        Admin
                                    </a>
                                <?php endif; ?>
                                <a href="inicio/logout.php" class="btn btn-danger btn-sm">
                                    Salir
                                </a>
                            <?php else: ?>
                                <a href="inicio/login.php" class="btn btn-outline btn-sm">
                                    Ingresar
                                </a>
                                <a href="inicio/register.php" class="btn btn-primary btn-sm">
                                    Registro
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <a href="carrito/carrito.php" class="btn cart-btn">
                            🛒 Carrito
                            <span class="cart-count"><?php echo $carrito_count; ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Enhanced filters section with better UX -->
    <section class="section">
        <div class="container">
            <?php if (isset($error_db)): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo htmlspecialchars($error_db); ?>
                </div>
            <?php endif; ?>
            
            <div class="filters-section">
                <div class="filters-header">
                    <h2 class="filters-title">Buscar y Filtrar Productos</h2>
                    <p style="color: var(--gray-600); margin: 0;">Encuentra exactamente lo que buscas con nuestros filtros avanzados</p>
                </div>
                
                <form method="GET" id="filters-form">
                    <div class="filters-grid">
                        <div class="filter-group">
                            <label class="filter-label" for="busqueda">Buscar productos</label>
                            <input type="text" id="busqueda" name="busqueda" class="filter-input"
                                   value="<?php echo htmlspecialchars($filtro_busqueda); ?>" 
                                   placeholder="Nombre, marca o descripción...">
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label" for="marca">Marca</label>
                            <select id="marca" name="marca" class="filter-select">
                                <option value="">Todas las marcas</option>
                                <?php foreach ($marcas_disponibles as $marca): ?>
                                    <option value="<?php echo htmlspecialchars($marca); ?>" 
                                            <?php echo $filtro_marca === $marca ? 'selected' : ''; ?>>
                                        <?php echo htmlspecialchars($marca); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label" for="precio_min">Precio mínimo</label>
                            <input type="number" id="precio_min" name="precio_min" class="filter-input"
                                   step="0.01" min="0" value="<?php echo $filtro_precio_min !== null ? $filtro_precio_min : ''; ?>" 
                                   placeholder="$0.00">
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label" for="precio_max">Precio máximo</label>
                            <input type="number" id="precio_max" name="precio_max" class="filter-input"
                                   step="0.01" min="0" value="<?php echo $filtro_precio_max !== null ? $filtro_precio_max : ''; ?>" 
                                   placeholder="$999.99">
                        </div>
                        
                        <div class="filter-group">
                            <label class="filter-label" for="orden">Ordenar por</label>
                            <select id="orden" name="orden" class="filter-select">
                                <option value="recientes" <?php echo $orden === 'recientes' ? 'selected' : ''; ?>>Más recientes</option>
                                <option value="precio_asc" <?php echo $orden === 'precio_asc' ? 'selected' : ''; ?>>Precio: menor a mayor</option>
                                <option value="precio_desc" <?php echo $orden === 'precio_desc' ? 'selected' : ''; ?>>Precio: mayor a menor</option>
                                <option value="nombre" <?php echo $orden === 'nombre' ? 'selected' : ''; ?>>Nombre A-Z</option>
                                <option value="marca" <?php echo $orden === 'marca' ? 'selected' : ''; ?>>Por marca</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="filters-actions">
                        <button type="submit" class="btn btn-primary">
                            Buscar Productos
                        </button>
                        <a href="productos.php" class="btn btn-outline">
                            Limpiar Filtros
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Enhanced results section with better presentation -->
    <section class="section">
        <div class="container">
            <div class="results-header">
                <h2 class="results-title">
                    <?php if (!empty($filtro_busqueda) || !empty($filtro_marca) || $filtro_precio_min !== null || $filtro_precio_max !== null): ?>
                        Resultados de Búsqueda
                    <?php else: ?>
                        Catálogo Completo
                    <?php endif; ?>
                </h2>
                <div class="results-count">
                    <?php if (count($productos) > 0): ?>
                        <?php echo count($productos); ?> producto<?php echo count($productos) !== 1 ? 's' : ''; ?> encontrado<?php echo count($productos) !== 1 ? 's' : ''; ?>
                    <?php else: ?>
                        Sin resultados
                    <?php endif; ?>
                </div>
            </div>

            <?php if (empty($productos)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">🔍</div>
                    <h3 class="empty-state-title">No se encontraron productos</h3>
                    <p class="empty-state-text">
                        <?php if (!empty($filtro_busqueda) || !empty($filtro_marca) || $filtro_precio_min !== null || $filtro_precio_max !== null): ?>
                            Intenta ajustar los filtros de búsqueda para encontrar más productos.
                        <?php else: ?>
                            Actualmente no hay productos disponibles en nuestro catálogo.
                        <?php endif; ?>
                    </p>
                    <div style="display: flex; gap: var(--space-md); justify-content: center; flex-wrap: wrap;">
                        <a href="productos.php" class="btn btn-primary">
                            Ver Todos los Productos
                        </a>
                        <a href="index.php" class="btn btn-outline">
                            Volver al Inicio
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($productos as $producto): ?>
                        <article class="product-card animate-fade-in">
                            <div class="product-image">
                                <?php if (!empty($producto['imagen']) && file_exists($producto['imagen'])): ?>
                                    <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" 
                                         alt="<?php echo htmlspecialchars($producto['nombre']); ?>"
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="image-placeholder">
                                        <div class="image-placeholder-icon">👟</div>
                                        <p>Imagen no disponible</p>
                                    </div>
                                <?php endif; ?>
                                
                                <?php if ($producto['stock'] <= 5 && $producto['stock'] > 0): ?>
                                    <div class="product-badge">Últimas unidades</div>
                                <?php elseif ($producto['destacado']): ?>
                                    <div class="product-badge" style="background: var(--primary); color: var(--white);">Destacado</div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-content">
                                <?php if (!empty($producto['marca'])): ?>
                                    <span class="product-brand"><?php echo htmlspecialchars($producto['marca']); ?></span>
                                <?php endif; ?>
                                
                                <h3 class="product-title"><?php echo htmlspecialchars($producto['nombre']); ?></h3>
                                
                                <?php if (!empty($producto['descripcion'])): ?>
                                    <p class="product-description">
                                        <?php echo htmlspecialchars(substr($producto['descripcion'], 0, 120)); ?>
                                        <?php if (strlen($producto['descripcion']) > 120): ?>...<?php endif; ?>
                                    </p>
                                <?php endif; ?>
                                
                                <div class="product-details">
                                    <span class="product-detail">Stock: <?php echo $producto['stock']; ?></span>
                                    <?php if (!empty($producto['categoria'])): ?>
                                        <span class="product-detail"><?php echo htmlspecialchars($producto['categoria']); ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="product-price">
                                    $<?php echo number_format($producto['precio'], 2); ?>
                                </div>
                                
                                <div class="product-actions">
                                    <form action="carrito/agregar_carrito.php" method="post" class="form-add-cart">
                                        <input type="hidden" name="producto_id" value="<?php echo $producto['id']; ?>">
                                        <input type="hidden" name="nombre" value="<?php echo htmlspecialchars($producto['nombre']); ?>">
                                        <input type="hidden" name="precio" value="<?php echo $producto['precio']; ?>">

                                        <label for="talla-<?php echo $producto['id']; ?>">Seleccionar talla:</label>
                                        <select name="talla" id="talla-<?php echo $producto['id']; ?>" required>
                                            <option value="">Elige una talla</option>
                                            <?php
                                            $stmt_tallas = $pdo->prepare("SELECT talla, stock FROM producto_tallas WHERE producto_id = ? AND stock > 0 ORDER BY talla");
                                            $stmt_tallas->execute([$producto['id']]);
                                            $tallas = $stmt_tallas->fetchAll(PDO::FETCH_ASSOC);

                                            if ($tallas) {
                                                foreach ($tallas as $t) {
                                                    echo "<option value='{$t['talla']}'>Talla {$t['talla']} ({$t['stock']} disponibles)</option>";
                                                }
                                            } else {
                                                echo "<option disabled>Sin tallas disponibles</option>";
                                            }
                                            ?>
                                        </select>

                                        <?php if ($producto['stock'] > 0): ?>
                                            <button type="submit" class="btn btn-primary btn-add-cart">
                                                Agregar al Carrito
                                            </button>
                                        <?php else: ?>
                                            <button type="button" class="btn btn-out-stock" disabled>
                                                Sin Stock
                                            </button>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                
                <!-- Added back to top button -->
                <div class="text-center">
                    <a href="#" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;" class="btn btn-outline">
                        ↑ Volver Arriba
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Updated footer with consistent styling -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>ZapaShop Premium</h4>
                    <p>
                        Líder en calzado premium con más de 10 años de experiencia en el mercado. 
                        Ofrecemos las mejores marcas internacionales con calidad garantizada y 
                        servicio al cliente excepcional.
                    </p>
                </div>
                
                <div class="footer-section">
                    <h4>Enlaces Rápidos</h4>
                    <ul>
                        <li><a href="index.php">Inicio</a></li>
                        <li><a href="productos.php">Catálogo</a></li>
                        <li><a href="carrito/carrito.php">Mi Carrito</a></li>
                        <?php if (isset($_SESSION['usuario_id'])): ?>
                            <li><a href="perfil/perfil.php">Mi Perfil</a></li>
                        <?php else: ?>
                            <li><a href="inicio/login.php">Iniciar Sesión</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Atención al Cliente</h4>
                    <ul>
                        <li>📞 +57 320 706 3401</li>
                        <li>📧 zapashopofficial@gmail.com</li>
                        <li>💬 Chat en vivo disponible</li>
                        <li>📍 Medellín, Colombia</li>
                        <li>🕒 Atención 24/7</li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h4>Síguenos</h4>
                    <p style="margin-bottom: var(--space-md);">Mantente al día con nuestras últimas ofertas</p>
                    <div class="social-icons">
                        <a href="https://x.com/zapashopoficial" target="_blank" rel="noopener">
                            <img src="img/x.jpeg" alt="Twitter" class="social-icons">
                        </a>
                        <a href="https://www.instagram.com/zapashop_official/" target="_blank" rel="noopener">
                            <img src="img/ig.webp" alt="Instagram" class="social-icons">
                        </a>
                        <a href="https://www.facebook.com/share/1Bqu46NMu3/" target="_blank" rel="noopener">
                            <img src="img/face.svg" alt="Facebook" class="social-icons">
                        </a>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 ZapaShop Premium. Todos los derechos reservados. | 
                   <a href="#" style="color: var(--gray-400);">Política de Privacidad</a> | 
                   <a href="#" style="color: var(--gray-400);">Términos de Servicio</a>
                </p>
            </div>
        </div>
    </footer>

    <!-- Enhanced JavaScript with better UX and error handling -->
    <script type="module">
        import { onDOMReady, debounce, AnimationUtils, FormUtils, setupViewToggle } from './js/utils.js';
        import { initializeCartFunctionality } from './js/cart.js';

        onDOMReady(() => {
            // Initialize cart functionality
            initializeCartFunctionality();

            // Auto-submit on filter changes
            const selectores = document.querySelectorAll('#marca, #orden');
            const debouncedSubmit = debounce(() => {
                document.getElementById('filters-form').submit();
            }, 300);

            selectores.forEach(selector => {
                selector.addEventListener('change', debouncedSubmit);
            });

            // Debounced search
            FormUtils.addDebouncedSearch('#busqueda', () => {
                document.getElementById('filters-form').submit();
            }, 1000);

            // Price validation
            const precioMin = document.getElementById('precio_min');
            const precioMax = document.getElementById('precio_max');
            
            function validatePrices() {
                const min = parseFloat(precioMin.value) || 0;
                const max = parseFloat(precioMax.value) || Infinity;
                
                if (min > max && precioMax.value !== '') {
                    precioMax.setCustomValidity('El precio máximo debe ser mayor al mínimo');
                } else {
                    precioMax.setCustomValidity('');
                }
            }
            
            precioMin.addEventListener('input', validatePrices);
            precioMax.addEventListener('input', validatePrices);

            // Animate product cards
            AnimationUtils.animateCards('.product-card', 100);
        });
    </script>
</body>
</html>
