<?php
session_start();
require_once __DIR__ . '/../config/database.php';

// Proteger ruta: solo usuarios logueados
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../inicio/login.php");
    exit;
}

// Obtener datos del usuario
$user_id = $_SESSION['usuario_id'];
$stmt = $pdo->prepare("SELECT id, nombre, email, fecha_registro, telefono, direccion, ciudad, fecha_nacimiento FROM usuarios WHERE id = ?");
$stmt->execute([$user_id]);
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Obtener pedidos del usuario (sin metodo_pago)
$pedidos_stmt = $pdo->prepare("
    SELECT p.id, p.referencia, p.total, p.estado, p.fecha,
           COUNT(pi.id) AS total_items
    FROM pedidos p
    LEFT JOIN pedido_items pi ON p.id = pi.pedido_id
    WHERE p.usuario_id = ?
    GROUP BY p.id
    ORDER BY p.fecha DESC
");
$pedidos_stmt->execute([$user_id]);
$pedidos = $pedidos_stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener estadísticas del usuario
$stats_stmt = $pdo->prepare("
    SELECT 
        COUNT(*) AS total_pedidos,
        COALESCE(SUM(total), 0) AS total_gastado,
        MAX(fecha) AS ultima_compra
    FROM pedidos
    WHERE usuario_id = ?
");
$stats_stmt->execute([$user_id]);
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

// Procesar mensajes de sesión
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
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Perfil - ZapaShop</title>
    <meta name="description" content="Gestiona tu perfil y revisa tu historial de compras en ZapaShop.">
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
                    <div class="logo-text">Zapa<span class="highlight">Shop</span></div>
                </a>
                <nav class="main-nav">
                    <a href="../index.php" class="nav-link">Inicio</a>
                    <a href="../productos.php" class="nav-link">Catálogo</a>
                    <a href="../index.php#features" class="nav-link">Servicios</a>
                    <a href="../index.php#footer" class="nav-link">Contacto</a>
                </nav>
                <div class="header-actions">
                    <div class="user-menu">
                        <span class="btn btn-ghost btn-sm">Hola, <?php echo htmlspecialchars($usuario['nombre']); ?></span>
                        <a href="perfil.php" class="btn btn-primary btn-sm">Mi Perfil</a>
                        <?php if (isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin'): ?>
                            <a href="../admin/productos.php" class="btn btn-ghost btn-sm">Admin</a>
                        <?php endif; ?>
                        <a href="../inicio/logout.php" class="btn btn-danger btn-sm">Salir</a>
                    </div>
                    <a href="../carrito/carrito.php" class="btn cart-btn">
                        🛒 Carrito
                        <span class="cart-count"><?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0; ?></span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</header>

<section class="hero" style="min-height:40vh;padding:var(--space-2xl)0;">
    <div class="container">
        <div class="hero-content" style="grid-template-columns:1fr;text-align:center;">
            <div class="hero-text">
                <h1>Mi Perfil</h1>
                <p class="hero-subtitle">Gestiona tu información personal y revisa tu historial de compras</p>
                <div class="hero-stats">
                    <div class="stat">
                        <span class="stat-number"><?php echo $stats['total_pedidos']; ?></span>
                        <span class="stat-label">Pedidos</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">$<?php echo number_format($stats['total_gastado'],0); ?></span>
                        <span class="stat-label">Total Gastado</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">
                            <?php 
                            if ($stats['ultima_compra']) {
                                $fecha = new DateTime($stats['ultima_compra']);
                                echo $fecha->format('M Y');
                            } else {
                                echo 'N/A';
                            }
                            ?>
                        </span>
                        <span class="stat-label">Última Compra</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (!empty($mensaje_success)): ?>
            <div class="alert alert-success">✅ <?php echo htmlspecialchars($mensaje_success); ?></div>
        <?php endif; ?>
        <?php if (!empty($mensaje_error)): ?>
            <div class="alert alert-error">⚠️ <?php echo htmlspecialchars($mensaje_error); ?></div>
        <?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--space-3xl);align-items:start;">
            <!-- Información Personal -->
            <div style="background:var(--white);border-radius:var(--radius-xl);padding:var(--space-xl);box-shadow:var(--shadow-sm);border:1px solid var(--gray-200);">
                <div class="section-header" style="text-align:left;margin-bottom:var(--space-xl);">
                    <h2 class="section-title" style="margin-bottom:var(--space-sm);">Información Personal</h2>
                    <p style="color:var(--gray-600);margin:0;">Actualiza tus datos</p>
                </div>
                <form action="perfil_update.php" method="POST" style="display:flex;flex-direction:column;gap:var(--space-lg);">
                    <div class="filter-group">
                        <label for="nombre">Nombre completo</label>
                        <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($usuario['nombre']); ?>" required>
                    </div>
                    <div class="filter-group">
                        <label for="email">Correo electrónico</label>
                        <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($usuario['email']); ?>" required>
                    </div>

                    <label>Teléfono:</label>
                    <input type="text" name="telefono" value="<?= htmlspecialchars($usuario['telefono'] ?? '') ?>">

                    <label>Dirección:</label>
                    <input type="text" name="direccion" value="<?= htmlspecialchars($usuario['direccion'] ?? '') ?>">

                    <label>Ciudad:</label>
                    <input type="text" name="ciudad" value="<?= htmlspecialchars($usuario['ciudad'] ?? '') ?>">

                    <label>Fecha de nacimiento:</label>
                    <input type="date" name="fecha_nacimiento" value="<?= htmlspecialchars($usuario['fecha_nacimiento'] ?? '') ?>">

                    <div class="filter-group">
                        <label for="password">Nueva contraseña (opcional)</label>
                        <input type="password" id="password" name="password" placeholder="Deja en blanco para mantener la actual">
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">Guardar Cambios</button>
                </form>
                <div style="margin-top:var(--space-xl);padding-top:var(--space-xl);border-top:1px solid var(--gray-200);">
                    <h4 style="color:var(--gray-700);margin-bottom:var(--space-md);">Información de la cuenta</h4>
                    <div style="display:flex;flex-direction:column;gap:var(--space-sm);">
                        <div style="display:flex;justify-content:space-between;">
                            <span>ID de usuario:</span><span>#<?php echo $usuario['id']; ?></span>
                        </div>
                        <div style="display:flex;justify-content:space-between;">
                            <span>Miembro desde:</span>
                            <span>
                                <?php 
                                if ($usuario['fecha_registro']) {
                                    $fecha = new DateTime($usuario['fecha_registro']);
                                    echo $fecha->format('d/m/Y');
                                } else {
                                    echo 'N/A';
                                }
                                ?>
                            </span>
                        </div>
                        <div style="display:flex;justify-content:space-between;">
                            <span>Tipo de cuenta:</span>
                            <span><?php echo ucfirst($_SESSION['rol'] ?? 'usuario'); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Historial de Compras -->
            <div style="background:var(--white);border-radius:var(--radius-xl);padding:var(--space-xl);box-shadow:var(--shadow-sm);border:1px solid var(--gray-200);">
                <div class="section-header" style="text-align:left;margin-bottom:var(--space-xl);">
                    <h2 class="section-title" style="margin-bottom:var(--space-sm);">Historial de Compras</h2>
                    <p style="color:var(--gray-600);margin:0;">Revisa tus pedidos anteriores</p>
                </div>
                <?php if (empty($pedidos)): ?>
                    <div style="text-align:center;padding:var(--space-3xl) var(--space-lg);">
                        <div style="font-size:3rem;margin-bottom:var(--space-lg);">🛒</div>
                        <h3 style="color:var(--gray-700);margin-bottom:var(--space-md);">Sin pedidos aún</h3>
                        <p style="color:var(--gray-600);margin-bottom:var(--space-xl);">Aún no has realizado ninguna compra. ¡Explora nuestro catálogo!</p>
                        <a href="../productos.php" class="btn btn-primary">Explorar Productos</a>
                    </div>
                <?php else: ?>
                    <div style="display:flex;flex-direction:column;gap:var(--space-lg);max-height:500px;overflow-y:auto;">
                        <?php foreach ($pedidos as $pedido): ?>
                            <div style="border:1px solid var(--gray-200);border-radius:var(--radius-lg);padding:var(--space-lg);">
                                <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:var(--space-md);">
                                    <div>
                                        <h4 style="color:var(--dark);margin-bottom:var(--space-xs);">Pedido #<?php echo htmlspecialchars($pedido['referencia']); ?></h4>
                                        <div style="display:flex;gap:var(--space-md);flex-wrap:wrap;">
                                            <span><?php echo $pedido['total_items']; ?> producto<?php echo $pedido['total_items']!=1?'s':''; ?></span>
                                            <span>
                                                <?php $fecha = new DateTime($pedido['fecha']); echo $fecha->format('d/m/Y H:i'); ?>
                                            </span>
                                        </div>
                                    </div>
                                    <div style="text-align:right;">
                                        <div style="font-size:1.25rem;font-weight:800;color:var(--primary);margin-bottom:var(--space-xs);">
                                            $<?php echo number_format($pedido['total'],2); ?>
                                        </div>
                                        <span style="padding:var(--space-xs) var(--space-sm);border-radius:var(--radius-full);font-size:0.75rem;font-weight:600;
                                            <?php 
                                            switch(strtolower($pedido['estado'])) {
                                                case 'completado': echo 'background:var(--success);color:white;'; break;
                                                case 'pendiente': echo 'background:var(--warning);color:var(--dark);'; break;
                                                case 'cancelado': echo 'background:var(--danger);color:white;'; break;
                                                default: echo 'background:var(--gray-200);color:var(--gray-700);';
                                            } ?>">
                                            <?php echo ucfirst($pedido['estado']); ?>
                                        </span>
                                    </div>
                                </div>
                                <div style="display:flex;justify-content:flex-end;">
                                    <a href="pedido_detalle.php?id=<?php echo $pedido['id']; ?>" class="btn btn-outline btn-sm">Ver Detalles</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($pedidos) > 5): ?>
                        <div style="text-align:center;margin-top:var(--space-lg);">
                            <a href="historial_completo.php" class="btn btn-ghost">Ver Historial Completo</a>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<footer class="footer">
    <div class="container">
        <div class="footer-bottom">
            <p>&copy; 2025 ZapaShop Premium. Todos los derechos reservados.</p>
        </div>
    </div>
</footer>

<script>
document.addEventListener('DOMContentLoaded',function(){
    const form=document.querySelector('form[action="perfil_update.php"]');
    if(form){
        form.addEventListener('submit',function(e){
            const nombre=document.getElementById('nombre').value.trim();
            const email=document.getElementById('email').value.trim();
            if(nombre.length<2){e.preventDefault();alert('El nombre debe tener al menos 2 caracteres');return;}
            if(!email.includes('@')){e.preventDefault();alert('Por favor ingresa un email válido');return;}
            const button=this.querySelector('button[type="submit"]');
            button.textContent='Guardando...';button.disabled=true;
        });
    }
});
</script>

<style>
@media (max-width:768px){
    [style*="grid-template-columns:1fr 1fr"]{display:block!important;}
    [style*="grid-template-columns:1fr 1fr"]>div:last-child{margin-top:var(--space-xl);}
}
</style>
</body>
</html>
