<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = htmlspecialchars(trim($_POST['nombre']));
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    
    if (empty($nombre) || empty($email) || empty($password)) {
        $error = "Todos los campos son obligatorios";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "El email no es válido";
    } elseif ($password !== $confirm_password) {
        $error = "Las contraseñas no coinciden";
    } elseif (strlen($password) < 6) {
        $error = "La contraseña debe tener al menos 6 caracteres";
    } else {
        try {
            
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
            $stmt->execute([$email]);
            
            if ($stmt->fetch()) {
                $error = "Este email ya está registrado";
            } else {
                
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password) VALUES (?, ?, ?)");
                $stmt->execute([$nombre, $email, $password_hash]);

                
                $usuario_id = $pdo->lastInsertId();
                $_SESSION['usuario_id'] = $usuario_id;
                $_SESSION['usuario_nombre'] = $nombre;
                $_SESSION['usuario_email'] = $email;

                
                header("Location: ../index.php");
                exit();
            }
        } catch(PDOException $e) {
            $error = "Error en el sistema: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - ZapaShop</title>
    <meta name="description" content="Crea tu cuenta en ZapaShop y accede a ofertas exclusivas, historial de pedidos y una experiencia de compra personalizada.">
    <!-- Updated to use unified CSS framework instead of registro.css -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="icon" type="image/x-icon" href="../img/logo.jpg">
</head>
<body style="background: linear-gradient(135deg, var(--gray-100) 0%, var(--primary-ultra-light) 100%); min-height: 100vh;">
    <!-- Added simplified header for auth pages -->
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

    <!-- Updated registration form with modern styling using unified CSS framework -->
    <section style="padding: var(--space-3xl) 0; display: flex; align-items: center; justify-content: center; min-height: 70vh;">
        <div class="container">
            <div style="max-width: 450px; margin: 0 auto;">
                <!-- Registration card with modern styling -->
                <div style="background: var(--white); border-radius: var(--radius-2xl); padding: var(--space-3xl); box-shadow: var(--shadow-xl); border: 1px solid var(--gray-200);">
                    <div style="text-align: center; margin-bottom: var(--space-3xl);">
                        <h1 style="font-size: 2rem; font-weight: 800; color: var(--dark); margin-bottom: var(--space-sm);">
                            Crear Cuenta
                        </h1>
                        <p style="color: var(--gray-600); margin: 0;">
                            Únete a nuestra comunidad y disfruta de beneficios exclusivos
                        </p>
                    </div>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-error" style="margin-bottom: var(--space-xl);">
                            ⚠️ <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <form method="POST" style="display: flex; flex-direction: column; gap: var(--space-lg);" id="register-form">
                        <div class="filter-group">
                            <label class="filter-label" for="nombre">Nombre completo</label>
                            <input type="text" id="nombre" name="nombre" class="filter-input"
                                   value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>" 
                                   required placeholder="Tu nombre completo" autocomplete="name">
                        </div>

                        <div class="filter-group">
                            <label class="filter-label" for="email">Correo electrónico</label>
                            <input type="email" id="email" name="email" class="filter-input"
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" 
                                   required placeholder="tu@email.com" autocomplete="email">
                        </div>

                        <div class="filter-group">
                            <label class="filter-label" for="password">Contraseña</label>
                            <input type="password" id="password" name="password" class="filter-input"
                                   required placeholder="Mínimo 6 caracteres" autocomplete="new-password">
                            <div style="font-size: 0.75rem; color: var(--gray-500); margin-top: var(--space-xs);">
                                Debe tener al menos 6 caracteres
                            </div>
                        </div>

                        <div class="filter-group">
                            <label class="filter-label" for="confirm_password">Confirmar contraseña</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="filter-input"
                                   required placeholder="Repite tu contraseña" autocomplete="new-password">
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg" style="width: 100%; justify-content: center; margin-top: var(--space-md);" id="register-btn">
                            Crear Cuenta
                        </button>
                    </form>

                    <!-- Enhanced registration links with better styling -->
                    <div style="margin-top: var(--space-xl); text-align: center;">
                        <div style="display: flex; align-items: center; margin: var(--space-xl) 0;">
                            <hr style="flex: 1; border: none; border-top: 1px solid var(--gray-300);">
                            <span style="padding: 0 var(--space-md); color: var(--gray-500); font-size: 0.875rem;">o</span>
                            <hr style="flex: 1; border: none; border-top: 1px solid var(--gray-300);">
                        </div>
                        
                        <p style="color: var(--gray-600); margin-bottom: var(--space-md);">
                            ¿Ya tienes cuenta? 
                            <a href="login.php" style="color: var(--primary); font-weight: 600; text-decoration: none;">
                                Inicia sesión aquí
                            </a>
                        </p>
                        
                        <a href="../index.php" style="color: var(--gray-500); text-decoration: none; font-size: 0.875rem;">
                            ← Volver al inicio
                        </a>
                    </div>
                </div>

                <!-- Additional benefits section -->
                <div style="margin-top: var(--space-xl); text-align: center;">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(120px, 1fr)); gap: var(--space-lg); margin-top: var(--space-xl);">
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: var(--space-sm);">🎁</div>
                            <p style="color: var(--gray-600); font-size: 0.875rem;">Ofertas exclusivas</p>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: var(--space-sm);">📦</div>
                            <p style="color: var(--gray-600); font-size: 0.875rem;">Historial de pedidos</p>
                        </div>
                        <div style="text-align: center;">
                            <div style="font-size: 2rem; margin-bottom: var(--space-sm);">⚡</div>
                            <p style="color: var(--gray-600); font-size: 0.875rem;">Checkout rápido</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Enhanced JavaScript with better validation and UX -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('register-form');
            const registerBtn = document.getElementById('register-btn');
            const nombreInput = document.getElementById('nombre');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirm_password');

            // Form validation
            form.addEventListener('submit', function(e) {
                const nombre = nombreInput.value.trim();
                const email = emailInput.value.trim();
                const password = passwordInput.value.trim();
                const confirmPassword = confirmPasswordInput.value.trim();

                if (!nombre || !email || !password || !confirmPassword) {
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

                if (password !== confirmPassword) {
                    e.preventDefault();
                    showError('Las contraseñas no coinciden');
                    confirmPasswordInput.focus();
                    return;
                }

                // Show loading state
                registerBtn.textContent = 'Creando cuenta...';
                registerBtn.disabled = true;
            });

            // Real-time validation
            emailInput.addEventListener('blur', function() {
                if (this.value && !isValidEmail(this.value)) {
                    this.style.borderColor = 'var(--danger)';
                } else {
                    this.style.borderColor = 'var(--gray-300)';
                }
            });

            passwordInput.addEventListener('input', function() {
                const password = this.value;
                if (password.length > 0 && password.length < 6) {
                    this.style.borderColor = 'var(--danger)';
                } else {
                    this.style.borderColor = 'var(--gray-300)';
                }
            });

            confirmPasswordInput.addEventListener('input', function() {
                const password = passwordInput.value;
                const confirmPassword = this.value;
                
                if (confirmPassword.length > 0 && password !== confirmPassword) {
                    this.style.borderColor = 'var(--danger)';
                } else {
                    this.style.borderColor = 'var(--gray-300)';
                }
            });

            // Enter key support
            confirmPasswordInput.addEventListener('keypress', function(e) {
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
            const form = document.getElementById('register-form');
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
