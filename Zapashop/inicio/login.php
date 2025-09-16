<?php
session_start();
require_once '../config/database.php';

// Redirect if already logged in
if (isset($_SESSION['usuario_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Todos los campos son obligatorios";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            $usuario = $stmt->fetch();
            
            if ($usuario && password_verify($password, $usuario['password'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'];
                $_SESSION['rol'] = $usuario['rol'];
                $_SESSION['usuario_email'] = $usuario['email'];
                
                // Redirect to intended page or home
                $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '../index.php';
                header("Location: " . $redirect);
                exit();
            } else {
                $error = "Email o contraseña incorrectos";
            }
        } catch(PDOException $e) {
            $error = "Error en el sistema. Por favor intenta más tarde.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - ZapaShop</title>
    <meta name="description" content="Inicia sesión en tu cuenta de ZapaShop para acceder a tu perfil y realizar compras.">
    <!-- Updated to use unified CSS framework -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" type="image/x-icon" href="../img/logo.jpg">
</head>
<body style="background: linear-gradient(135deg, var(--gray-100) 0%, var(--primary-ultra-light) 100%); min-height: 100vh;">
    <!-- Simplified header for auth pages -->
    <header style="background: transparent; box-shadow: none; position: relative;">
        <div class="header-main" style="padding: var(--space-lg) 0;">
            <div class="container">
                <div class="header-content" style="justify-content: center;">
                    <a href="../index.php" class="logo">
                        <div class="logo-icon">👟</div>
                        <div class="logo-text">
                            Zapa<span class="highlight">Shop</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Modern login form with enhanced design -->
    <section style="padding: var(--space-3xl) 0; display: flex; align-items: center; justify-content: center; min-height: 70vh;">
        <div class="container">
            <div style="max-width: 400px; margin: 0 auto;">
                <!-- Login card with modern styling -->
                <div style="background: var(--white); border-radius: var(--radius-2xl); padding: var(--space-3xl); box-shadow: var(--shadow-xl); border: 1px solid var(--gray-200);">
                    <div style="text-align: center; margin-bottom: var(--space-3xl);">
                        <h1 style="font-size: 2rem; font-weight: 800; color: var(--dark); margin-bottom: var(--space-sm);">
                            Iniciar Sesión
                        </h1>
                        <p style="color: var(--gray-600); margin: 0;">
                            Accede a tu cuenta para continuar comprando
                        </p>
                    </div>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-error" style="margin-bottom: var(--space-xl);">
                            ⚠️ <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" style="display: flex; flex-direction: column; gap: var(--space-lg);" id="login-form">
                        <div class="filter-group">
                            <label class="filter-label" for="email">Correo electrónico</label>
                            <input type="email" id="email" name="email" class="filter-input"
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                   required placeholder="tu@email.com" autocomplete="email">
                        </div>

                        <div class="filter-group">
                            <label class="filter-label" for="password">Contraseña</label>
                            <input type="password" id="password" name="password" class="filter-input"
                                   required placeholder="Tu contraseña" autocomplete="current-password">
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center; margin-top: var(--space-md);" id="login-btn">
                            Iniciar Sesión
                        </button>
                    </form>

                    <!-- Enhanced login links with better styling -->
                    <div style="margin-top: var(--space-xl); text-align: center;">
                        <div style="display: flex; align-items: center; margin: var(--space-xl) 0;">
                            <hr style="flex: 1; border: none; border-top: 1px solid var(--gray-300);">
                            <span style="padding: 0 var(--space-md); color: var(--gray-500); font-size: 0.875rem;">o</span>
                            <hr style="flex: 1; border: none; border-top: 1px solid var(--gray-300);">
                        </div>
                        
                        <p style="color: var(--gray-600); margin-bottom: var(--space-md);">
                            ¿No tienes cuenta? 
                            <a href="register.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">
                                Regístrate aquí
                            </a>
                        </p>
                        
                        <a href="../index.php" style="color: var(--gray-500); text-decoration: none; font-size: 0.875rem;">
                            ← Volver al inicio
                        </a>
                    </div>
                </div>

                <!-- Additional features section -->
                <div style="margin-top: var(--space-xl); text-align: center;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: var(--space-lg); margin-top: var(--space-xl);">
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: var(--space-sm);">🛒</div>
                            <p style="color: var(--gray-600); font-size: 0.875rem;">Carrito guardado</p>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: var(--space-sm);">📦</div>
                            <p style="color: var(--gray-600); font-size: 0.875rem;">Historial de pedidos</p>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: var(--space-sm);">🎯</div>
                            <p style="color: var(--gray-600); font-size: 0.875rem;">Ofertas personalizadas</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced JavaScript with better UX -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('login-form');
            const loginBtn = document.getElementById('login-btn');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');

            // Form validation
            form.addEventListener('submit', function(e) {
                const email = emailInput.value.trim();
                const password = passwordInput.value.trim();

                if (!email || !password) {
                    e.preventDefault();
                    showError('Por favor completa todos los campos');
                    return;
                }

                if (!isValidEmail(email)) {
                    e.preventDefault();
                    showError('Por favor ingresa un email válido');
                    emailInput.focus();
                    return;
                }

                if (password.length < 6) {
                    e.preventDefault();
                    showError('La contraseña debe tener al menos 6 caracteres');
                    passwordInput.focus();
                    return;
                }

                // Show loading state
                loginBtn.textContent = 'Iniciando sesión...';
                loginBtn.disabled = true;
            });

            // Real-time validation
            emailInput.addEventListener('blur', function() {
                if (this.value && !isValidEmail(this.value)) {
                    this.style.borderColor = 'var(--danger)';
                } else {
                    this.style.borderColor = 'var(--gray-300)';
                }
            });

            // Enter key support
            passwordInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    form.submit();
                }
            });

            // Auto-hide error alerts
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.animation = 'fadeOut 0.5s ease-out';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            });
        });

        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        function showError(message) {
            // Remove existing error
            const existingError = document.querySelector('.alert-error');
            if (existingError) {
                existingError.remove();
            }

            // Create new error
            const errorDiv = document.createElement('div');
            errorDiv.className = 'alert alert-error';
            errorDiv.style.marginBottom = 'var(--space-xl)';
            errorDiv.innerHTML = `⚠️ ${message}`;

            // Insert before form
            const form = document.getElementById('login-form');
            form.parentNode.insertBefore(errorDiv, form);

            // Auto-hide after 5 seconds
            setTimeout(() => {
                errorDiv.style.animation = 'fadeOut 0.5s ease-out';
                setTimeout(() => errorDiv.remove(), 500);
            }, 5000);
        }

        // Add animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeOut {
                from { opacity: 1; transform: translateY(0); }
                to { opacity: 0; transform: translateY(-10px); }
            }
            
            .filter-input:focus {
                transform: translateY(-1px);
                box-shadow: var(--shadow-md);
            }
            
            .btn:hover {
                transform: translateY(-1px);
            }
        `;
        document.head.appendChild(style);
    </script>
</body>
</html>
