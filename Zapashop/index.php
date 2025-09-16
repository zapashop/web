<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}
$carrito_count = count($_SESSION['carrito']);

try {
    $stmt = $pdo->query("SELECT * FROM productos WHERE stock > 0 AND destacado = 1 ORDER BY fecha_creacion DESC LIMIT 8");
    $productos_destacados = $stmt->fetchAll();
} catch(PDOException $e) {
    $productos_destacados = [];
    $error_db = "Error al cargar productos: " . $e->getMessage();
}

try {
    $stmt_total = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE stock > 0");
    $total_productos = $stmt_total->fetch()['total'];
    
    $stmt_marcas = $pdo->query("SELECT COUNT(DISTINCT marca) as total FROM productos WHERE marca IS NOT NULL AND marca != ''");
    $total_marcas = $stmt_marcas->fetch()['total'];
} catch(PDOException $e) {
    $total_productos = 0;
    $total_marcas = 0;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZapaShop - Calzado de Alta Calidad</title>
    <meta name="description" content="Descubre nuestra colección premium de zapatillas. Marcas exclusivas, calidad superior y servicio excepcional.">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" type="image/x-icon" href="img/logo.jpg">
</head>
<body>
    <!-- Enhanced header with improved navigation structure -->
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
                        <a href="productos.php" class="nav-link">Catálogo</a>
                        <a href="#features" class="nav-link">Servicios</a>
                        <a href="#footer" class="nav-link">Contacto</a>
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

    <!-- Enhanced hero section with better visual hierarchy -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <div class="hero-text">
                    <h1>Calzado Premium para Cada Ocasión</h1>
                    <p class="hero-subtitle">
                        Descubre nuestra colección exclusiva de zapatillas de las mejores marcas mundiales. 
                        Calidad superior, diseño innovador y comodidad excepcional para cada paso que das.
                    </p>
                    
                    <div class="hero-stats">
                        <div class="stat">
                            <span class="stat-number"><?php echo $total_productos; ?>+</span>
                            <span class="stat-label">Productos</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number"><?php echo $total_marcas; ?>+</span>
                            <span class="stat-label">Marcas</span>
                        </div>
                        <div class="stat">
                            <span class="stat-number">98%</span>
                            <span class="stat-label">Satisfacción</span>
                        </div>
                    </div>
                    
                    <div class="hero-actions">
                        <a href="productos.php" class="btn btn-primary btn-lg">
                            Explorar Catálogo
                        </a>
                        <a href="#features" class="btn btn-outline btn-lg">
                            Conocer Más
                        </a>
                    </div>
                </div> 
                <div class="hero-visual">
                    <div class="hero-image">
                        <img src="img/logo.jpg" alt="ZapaShop - Calzado Premium" class="hero-logo">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Improved products section with better error handling -->
    <section class="section">
        <div class="container">
            <?php if (isset($error_db)): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo htmlspecialchars($error_db); ?>
                </div>
            <?php endif; ?>
            
            <div class="section-header">
                <h2 class="section-title">Productos Destacados</h2>
                <p class="section-subtitle">
                    Selección especial de nuestras zapatillas más populares y de mejor calidad, 
                    elegidas especialmente para ti por nuestros expertos en calzado.
                </p>
            </div>
            
            <?php if (empty($productos_destacados)): ?>
                <div class="empty-state">
                    <div class="empty-state-icon">🏗️</div>
                    <h3 class="empty-state-title">Catálogo en Preparación</h3>
                    <p class="empty-state-text">
                        Estamos preparando una increíble selección de productos premium para ti. 
                        Pronto tendrás acceso a las mejores marcas de calzado del mercado.
                    </p>
                    <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                        <a href="admin/productos.php" class="btn btn-primary">
                            Agregar Productos
                        </a>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="products-grid">
                    <?php foreach ($productos_destacados as $producto): ?>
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
                                    <div class="product-badge" style="background: var(--primary);">Destacado</div>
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
                
                <div class="text-center">
                    <a href="productos.php" class="btn btn-outline btn-lg">
                        Ver Catálogo Completo →
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Enhanced features section with better content -->
    <section id="features" class="section">
        <div class="container">
            <div class="features">
                <div class="section-header">
                    <h2 class="section-title">¿Por Qué Elegir ZapaShop?</h2>
                    <p class="section-subtitle">
                        Comprometidos con ofrecer la mejor experiencia de compra en calzado premium. 
                        Tu satisfacción es nuestra prioridad número uno.
                    </p>
                </div>
                
                <div class="features-grid">
                    <div class="feature">
                        <div class="feature-icon">🚚</div>
                        <h3 class="feature-title">Envío Express</h3>
                        <p class="feature-text">
                            Entrega rápida y segura en todo el país. Envío gratis en compras superiores a $500. 
                            Recibe tu pedido en 24-48 horas.
                        </p>
                    </div>
                    
                    <div class="feature">
                        <div class="feature-icon">🛡️</div>
                        <h3 class="feature-title">Garantía Total</h3>
                        <p class="feature-text">
                            Productos 100% originales con garantía de calidad y autenticidad. 
                            Respaldamos cada compra con certificados de originalidad.
                        </p>
                    </div>
                    
                    <div class="feature">
                        <div class="feature-icon">🔄</div>
                        <h3 class="feature-title">Cambios Fáciles</h3>
                        <p class="feature-text">
                            30 días para cambios y devoluciones sin preguntas. 
                            Proceso simple y rápido para tu tranquilidad.
                        </p>
                    </div>
                    
                    <div class="feature">
                        <div class="feature-icon">💳</div>
                        <h3 class="feature-title">Pago Seguro</h3>
                        <p class="feature-text">
                            Múltiples opciones de pago con tecnología de seguridad avanzada. 
                            Tus datos están protegidos con encriptación SSL.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Improved footer with better organization -->
    <footer id="footer" class="footer">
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
                    <p style="margin-bottom: var(--space-md);">Mantente al día con nuestras últimas ofertas y novedades</p>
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

    <!-- Enhanced JavaScript with better error handling -->
    <script type="module">
        import { onDOMReady, AnimationUtils } from './js/utils.js';
        import { initializeCartFunctionality } from './js/cart.js';

        onDOMReady(() => {
            // Initialize cart functionality
            initializeCartFunctionality();

            // Initialize animations
            const observer = AnimationUtils.createScrollObserver();
            
            document.querySelectorAll('.product-card, .feature-card').forEach((el) => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
                observer.observe(el);
            });

            AnimationUtils.addHoverEffects('.product-card');

            // Counter animations
            const statNumbers = document.querySelectorAll('.stat-number');
            const statsObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        const target = parseInt(entry.target.textContent);
                        AnimationUtils.animateCounter(entry.target, target);
                        statsObserver.unobserve(entry.target);
                    }
                });
            });

            statNumbers.forEach((stat) => {
                statsObserver.observe(stat);
            });

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
</body>
</html>
