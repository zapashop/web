<?php
require_once __DIR__ . '/../config/database.php';

try {
    // Encriptar la contraseña con bcrypt
    $password = password_hash('santiago123', PASSWORD_BCRYPT);

    // Insertar el nuevo administrador
    $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, email, password, rol) VALUES (?, ?, ?, ?)");
    $stmt->execute(['santiago', 'santiago@gmail.com', $password, 'admin']);

    echo "✅ Usuario administrador creado correctamente.<br>";
    echo "📧 Email: santiago@gmail.com<br>";
    echo "🔑 Contraseña: santiago123";
} catch(PDOException $e) {
    echo "❌ Error al crear administrador: " . $e->getMessage();
}
