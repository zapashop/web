<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../inicio/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_SESSION['usuario_id'];
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Nuevos campos
    $telefono = trim($_POST['telefono'] ?? '');
    $direccion = trim($_POST['direccion'] ?? '');
    $ciudad = trim($_POST['ciudad'] ?? '');
    $fecha_nacimiento = $_POST['fecha_nacimiento'] ?? null;

    $passwordCambiada = false;

    if (!empty($password)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE usuarios 
            SET nombre=?, email=?, password=?, telefono=?, direccion=?, ciudad=?, fecha_nacimiento=? 
            WHERE id=?");
        $stmt->execute([$nombre, $email, $hash, $telefono, $direccion, $ciudad, $fecha_nacimiento, $id]);
        $passwordCambiada = true;
    } else {
        $stmt = $pdo->prepare("UPDATE usuarios 
            SET nombre=?, email=?, telefono=?, direccion=?, ciudad=?, fecha_nacimiento=? 
            WHERE id=?");
        $stmt->execute([$nombre, $email, $telefono, $direccion, $ciudad, $fecha_nacimiento, $id]);
    }

    // Si se cambió la contraseña, enviamos un correo de confirmación
    if ($passwordCambiada) {
        $to = $email;
        $subject = "Confirmación de cambio de contraseña";
        $message = "Hola $nombre,\n\nTu contraseña ha sido cambiada exitosamente. "
                 . "Si no realizaste este cambio, contacta inmediatamente al soporte.\n\n"
                 . "Zapashop";
        $headers = "From: no-reply@tuweb.com\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        // Envío del correo (para producción usa PHPMailer o SMTP)
        @mail($to, $subject, $message, $headers);
    }

    $_SESSION['success'] = "✅ Datos actualizados correctamente.";
    header("Location: perfil.php");
    exit;
}
