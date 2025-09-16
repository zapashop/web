<?php
session_start();

if (!isset($_SESSION['carrito'])) {
    $_SESSION['carrito'] = [];
}

$total = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total += $item['precio'] * $item['cantidad'];
}

$mensaje_success = '';
$mensaje_error = '';

if (isset($_SESSION['success'])) {
    $mensaje_success = $_SESSION['success'];
    unset($_SESSION['success']);
}

if (isset($_SESSION['error'])) {
    $mensaje_error = $_SESSION['error'];
    unset($_SESSION['error']);
}

$envio = ($total >= 500) ? 0 : 15.00;
$impuestos = $total * 0.08;
$total_final = $total + $envio + $impuestos;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Compras - ZapaShop</title>
    <meta name="description" content="Revisa y gestiona los productos en tu carrito de compras. Proceso de compra seguro y confiable.">
    <!-- Updated to use unified CSS framework -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" type="image/x-icon" href="../img/logo.jpg">
</head>
<body>
    <!-- Updated header with consistent navigation -->
    <header>
        <div class="header-main">
            <div class="container">
                <div class="header-content">
                    <a href="../index.php" class="logo">
                        <div class="logo-icon">👟</div>
                        <div class="logo-text">
                            Zapa<span class="highlight">Shop</span>
                        </div>
                    </a>
                    
                    <nav class="main-nav">
                        <a href="../index.php" class="nav-link">Inicio</a>
                        <a href="../productos.php" class="nav-link">Catálogo</a>
                        <a href="../index.php#features" class="nav-link">Servicios</a>
                        <a href="../index.php#footer" class="nav-link">Contacto</a>
                    </nav>
                    
                    <div class="header-actions">
                        <div class="user-menu">
                            <?php if (isset($_SESSION['usuario_id'])): ?>
                                <span class="btn btn-ghost btn-sm">
                                    Hola, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>
                                </span>
                                <a href="../perfil/perfil.php" class="btn btn-ghost btn-sm">
                                    Mi Perfil
                                </a>
                                <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                                    <a href="../admin/productos.php" class="btn btn-ghost btn-sm">
                                        Admin
                                    </a>
                                <?php endif; ?>
                                <a href="../inicio/logout.php" class="btn btn-danger btn-sm">
                                    Salir
                                </a>
                            <?php else: ?>
                                <a href="../inicio/login.php" class="btn btn-outline btn-sm">
                                    Ingresar
                                </a>
                                <a href="../inicio/register.php" class="btn btn-primary btn-sm">
                                    Registro
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <a href="carrito.php" class="btn cart-btn">
                            🛒 Carrito
                            <span class="cart-count"><?php echo count($_SESSION['carrito']); ?></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Enhanced hero section for cart -->
    <section class="hero" style="min-height: 40vh; padding: var(--space-2xl) 0;">
        <div class="container">
            <div class="hero-content" style="grid-template-columns: 1fr; text-align: center;">
                <div class="hero-text">
                    <h1>Carrito de Compras</h1>
                    <p class="hero-subtitle">
                        Revisa tus productos seleccionados y procede con tu compra de forma segura
                    </p>
                    
                    <!-- Added breadcrumb navigation -->
                    <nav style="margin-top: var(--space-lg);">
                        <div style="display: flex; justify-content: center; align-items: center; gap: var(--space-sm); font-size: 0.875rem; color: var(--gray-600);">
                            <a href="../index.php" style="color: var(--primary);">Inicio</a>
                            <span>›</span>
                            <a href="../productos.php" style="color: var(--primary);">Catálogo</a>
                            <span>›</span>
                            <span style="color: var(--gray-800); font-weight: 600;">Carrito</span>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
    </section>

    <!-- Main cart content with improved styling -->
    <section class="section">
        <div class="container">
            <?php if (!empty($mensaje_success)): ?>
                <div class="alert alert-success">
                    ✅ <?php echo htmlspecialchars($mensaje_success); ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($mensaje_error)): ?>
                <div class="alert alert-error">
                    ⚠️ <?php echo htmlspecialchars($mensaje_error); ?>
                </div>
            <?php endif; ?>

            <?php if (empty($_SESSION['carrito'])): ?>
                <!-- Enhanced empty cart state -->
                <div class="empty-state">
                    <div class="empty-state-icon">🛒</div>
                    <h3 class="empty-state-title">Tu carrito está vacío</h3>
                    <p class="empty-state-text">
                        Parece que aún no has agregado ningún producto a tu carrito. 
                        Explora nuestro catálogo y encuentra las zapatillas perfectas para ti.
                    </p>
                    <div style="display: flex; gap: var(--space-lg); justify-content: center; flex-wrap: wrap; margin-top: var(--space-xl);">
                        <a href="../productos.php" class="btn btn-primary btn-lg">
                            Explorar Catálogo
                        </a>
                        <a href="../index.php" class="btn btn-outline btn-lg">
                            Volver al Inicio
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Cart items with modern card design -->
                <div style="display: grid; grid-template-columns: 1fr 400px; gap: var(--space-3xl); align-items: start;">
                    <div>
                        <div class="section-header" style="text-align: left; margin-bottom: var(--space-xl);">
                            <h2 class="section-title" style="margin-bottom: var(--space-sm);">Productos en tu Carrito</h2>
                            <p style="color: var(--gray-600); margin: 0;"><?php echo count($_SESSION['carrito']); ?> producto<?php echo count($_SESSION['carrito']) !== 1 ? 's' : ''; ?> seleccionado<?php echo count($_SESSION['carrito']) !== 1 ? 's' : ''; ?></p>
                        </div>
                        
                        <div style="display: flex; flex-direction: column; gap: var(--space-lg);">
                            <?php foreach ($_SESSION['carrito'] as $indice => $item): ?>
                                <div style="background: var(--white); border-radius: var(--radius-xl); padding: var(--space-xl); box-shadow: var(--shadow-sm); border: 1px solid var(--gray-200); transition: var(--transition-base);">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: var(--space-lg);">
                                        <div style="flex-grow: 1;">
                                            <h3 style="font-size: 1.25rem; font-weight: 700; color: var(--dark); margin-bottom: var(--space-sm);">
                                                <?php echo htmlspecialchars($item['nombre']); ?>
                                            </h3>
                                            
                                            <div style="display: flex; gap: var(--space-md); margin-bottom: var(--space-md); flex-wrap: wrap;">
                                                <?php if (!empty($item['marca'])): ?>
                                                    <span class="product-detail">
                                                        Marca: <?php echo htmlspecialchars($item['marca']); ?>
                                                    </span>
                                                <?php endif; ?>
                                                <?php if (!empty($item['talla'])): ?>
                                                    <span class="product-detail">
                                                        Talla: <?php echo htmlspecialchars($item['talla']); ?>
                                                    </span>
                                                <?php endif; ?>
                                                <span class="product-detail">
                                                    Cantidad: <?php echo $item['cantidad']; ?>
                                                </span>
                                            </div>
                                            
                                            <div style="display: flex; align-items: center; gap: var(--space-md);">
                                                <span style="font-size: 0.875rem; color: var(--gray-600);">
                                                    $<?php echo number_format($item['precio'], 2); ?> c/u
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <div style="display: flex; flex-direction: column; align-items: flex-end; gap: var(--space-md);">
                                            <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">
                                                $<?php echo number_format($item['precio'] * $item['cantidad'], 2); ?>
                                            </div>
                                            <a href="eliminar_carrito.php?indice=<?php echo $indice; ?>" 
                                               class="btn btn-danger btn-sm"
                                               onclick="return confirm('¿Estás seguro de eliminar este producto?')"
                                               title="Eliminar producto">
                                                Eliminar
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Enhanced cart summary with modern design -->
                    <div style="position: sticky; top: var(--space-xl);">
                        <div style="background: var(--white); border-radius: var(--radius-xl); padding: var(--space-xl); box-shadow: var(--shadow-md); border: 1px solid var(--gray-200);">
                            <h3 style="font-size: 1.5rem; font-weight: 700; color: var(--dark); margin-bottom: var(--space-lg); text-align: center;">
                                Resumen de Compra
                            </h3>
                            
                            <div style="display: flex; flex-direction: column; gap: var(--space-md); margin-bottom: var(--space-lg);">
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="color: var(--gray-600);">Subtotal (<?php echo count($_SESSION['carrito']); ?> productos)</span>
                                    <span style="font-weight: 600;">$<?php echo number_format($total, 2); ?></span>
                                </div>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="color: var(--gray-600);">Envío</span>
                                    <span style="font-weight: 600; <?php echo $envio === 0 ? 'color: var(--success);' : ''; ?>">
                                        <?php if ($envio === 0): ?>
                                            Gratis
                                        <?php else: ?>
                                            $<?php echo number_format($envio, 2); ?>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="color: var(--gray-600);">Impuestos (8%)</span>
                                    <span style="font-weight: 600;">$<?php echo number_format($impuestos, 2); ?></span>
                                </div>
                                
                                <hr style="border: none; border-top: 1px solid var(--gray-300); margin: var(--space-md) 0;">
                                
                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-size: 1.25rem; font-weight: 700; color: var(--dark);">Total</span>
                                    <span style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">
                                        $<?php echo number_format($total_final, 2); ?>
                                    </span>
                                </div>
                            </div>
                            
                            <?php if ($total < 500): ?>
                                <div style="background: var(--info); background: #e3f2fd; color: #1565c0; padding: var(--space-md); border-radius: var(--radius-md); margin-bottom: var(--space-lg); text-align: center; font-size: 0.875rem;">
                                    Agrega $<?php echo number_format(500 - $total, 2); ?> más para obtener envío gratis
                                </div>
                            <?php endif; ?>
                            
                            <form method="POST" action="checkout.php" style="margin-bottom: var(--space-lg);">
                                <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center;">
                                    Proceder al Pago
                                </button>
                            </form>
                            
                            <div style="display: flex; flex-direction: column; gap: var(--space-sm);">
                                <a href="../productos.php" class="btn btn-outline" style="width: 100%; justify-content: center;">
                                    Seguir Comprando
                                </a>
                                <a href="../index.php" class="btn btn-ghost" style="width: 100%; justify-content: center;">
                                    Volver al Inicio
                                </a>
                            </div>
                        </div>
                    </div>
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
                        Ofrecemos las mejores marcas internacionales con calidad garantizada.
                    </p>
                </div>
                
                <div class="footer-section">
                    <h4>Enlaces Rápidos</h4>
                    <ul>
                        <li><a href="../index.php">Inicio</a></li>
                        <li><a href="../productos.php">Catálogo</a></li>
                        <li><a href="carrito.php">Mi Carrito</a></li>
                        <?php if (isset($_SESSION['usuario_id'])): ?>
                            <li><a href="../perfil/perfil.php">Mi Perfil</a></li>
                        <?php else: ?>
                            <li><a href="../inicio/login.php">Iniciar Sesión</a></li>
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
                    <p style="margin-bottom: var(--space-md);">Mantente al día con nuestras ofertas</p>
                    <div class="social-icons">
                        <a href="https://x.com/zapashopoficial" target="_blank" rel="noopener">
                            <img src="../img/x.jpeg" alt="Twitter" class="social-icons">
                        </a>
                        <a href="https://www.instagram.com/zapashop_official/" target="_blank" rel="noopener">
                            <img src="../img/ig.webp" alt="Instagram" class="social-icons">
                        </a>
                        <a href="https://www.facebook.com/share/1Bqu46NMu3/" target="_blank" rel="noopener">
                            <img src="../img/face.svg" alt="Facebook" class="social-icons">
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

    <!-- Enhanced JavaScript for better UX -->
    <script>
        // Smooth animations for cart items
        document.addEventListener('DOMContentLoaded', function() {
            const cartItems = document.querySelectorAll('[style*="background: var(--white)"]');
            cartItems.forEach((item, index) => {
                item.style.animation = `fadeIn 0.6s ease-out ${index * 0.1}s both`;
            });
        });

        // Confirmation for item removal with better UX
        document.querySelectorAll('a[onclick*="confirm"]').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                const productName = this.closest('[style*="background: var(--white)"]')
                    .querySelector('h3').textContent.trim();
                
                if (confirm(`¿Estás seguro de eliminar "${productName}" del carrito?`)) {
                    window.location.href = this.href;
                }
            });
        });

        // Add loading state to checkout button
        document.querySelector('form[action="checkout.php"]').addEventListener('submit', function() {
            const button = this.querySelector('button');
            button.textContent = 'Procesando...';
            button.disabled = true;
        });
    </script>

    <!-- Responsive design adjustments -->
    <style>
        @media (max-width: 768px) {
            [style*="grid-template-columns: 1fr 400px"] {
                display: block !important;
            }
            
            [style*="position: sticky"] {
                position: static !important;
                margin-top: var(--space-xl);
            }
        }
    </style>
</body>
</html>
