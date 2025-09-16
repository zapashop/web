<?php
function require_login() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start(); // aseguramos que la sesión esté activa solo si no hay otra
    }

    if (!isset($_SESSION['usuario_id'])) {
        // Si no hay sesión, mandamos al login
        header("Location: /Zapashop/inicio/login.php");
        exit();
    }
}

function require_admin() {
    require_login();
    if ($_SESSION['rol'] !== 'admin') {
        // Si no es admin, lo mandamos al inicio
        header("Location: /Zapashop/index.php?error=permiso");
        exit();
    }
}
