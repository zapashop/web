<?php
session_start();
require_once '../config/database.php';

function is_ajax() {
    return !empty($_SERVER['HTTP_X_REQUESTED_WITH']) 
        && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';
}

function json_response($ok, $msg) {
    header('Content-Type: application/json; charset=UTF-8');
    $total = isset($_SESSION['carrito']) ? array_sum(array_column($_SESSION['carrito'], 'cantidad')) : 0;
    echo json_encode([
        'success' => (bool)$ok,
        'message' => $msg,
        'total_items' => $total
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    if (is_ajax()) json_response(false, 'Método no permitido');
    header('Location: ../index.php');
    exit;
}

$producto_id = isset($_POST["producto_id"]) ? intval($_POST["producto_id"]) : 0;
$nombre      = isset($_POST["nombre"]) ? trim($_POST["nombre"]) : '';
$precio      = isset($_POST["precio"]) ? floatval($_POST["precio"]) : 0;
$talla       = isset($_POST["talla"]) ? trim($_POST["talla"]) : '';

if ($producto_id <= 0 || $precio <= 0 || $nombre === '' || $talla === '') {
    $msg = "Datos del producto inválidos";
    if (is_ajax()) json_response(false, $msg);
    $_SESSION['error'] = $msg;
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));
    exit;
}

try {
    // 🔹 Verificamos que el producto exista y tenga stock en la talla elegida
    $stmt = $pdo->prepare("SELECT p.id, p.nombre, p.precio, p.marca, pt.talla, pt.stock 
                           FROM productos p
                           JOIN producto_tallas pt ON p.id = pt.producto_id
                           WHERE p.id = ? AND pt.talla = ? AND pt.stock > 0");
    $stmt->execute([$producto_id, $talla]);
    $producto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$producto) {
        $msg = "Producto o talla no disponible";
        if (is_ajax()) json_response(false, $msg);
        $_SESSION['error'] = $msg;
        header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));
        exit;
    }

    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }

    $producto_en_carrito = false;
    foreach ($_SESSION['carrito'] as &$item) {
        // 🔹 Se considera el ID y la talla para evitar mezclar tallas
        if ($item['producto_id'] == $producto_id && $item['talla'] == $talla) {
            $item['cantidad']++;
            $producto_en_carrito = true;
            break;
        }
    }
    unset($item);

    if (!$producto_en_carrito) {
        $_SESSION['carrito'][] = [
            "producto_id" => $producto['id'],
            "nombre"      => $producto['nombre'],
            "precio"      => $producto['precio'],
            "cantidad"    => 1,
            "marca"       => $producto['marca'] ?? '',
            "talla"       => $producto['talla']
        ];
    }

    $okMsg = "Producto agregado al carrito (Talla {$talla})";
    if (is_ajax()) json_response(true, $okMsg);

    $_SESSION['success'] = $okMsg;
    $referer = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../index.php';
    header("Location: " . $referer);
    exit;

} catch (PDOException $e) {
    $msg = "Error al agregar producto al carrito";
    if (is_ajax()) json_response(false, $msg);
    $_SESSION['error'] = $msg;
    header("Location: " . ($_SERVER['HTTP_REFERER'] ?? '../index.php'));
    exit;
}
