<?php
require_once 'conexion.php';
require_once 'funciones/funciones.php';

controlarExpiracionSesion();
regenerarIdSesionSeguro();
inicializarCarrito();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$token = $_POST['token_csrf'] ?? '';
if (!validarTokenCSRF($token)) {
    die("<p class='mensaje error'>Error de seguridad: token CSRF inválido.</p>");
}

$idProducto = filter_input(INPUT_POST, 'idProducto', FILTER_VALIDATE_INT);
$cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_VALIDATE_INT);

if (!$idProducto || !$cantidad || $cantidad <= 0) {
    die("<p class='mensaje error'>Los datos del producto o la cantidad no son válidos.</p>");
}

$producto = obtenerProductoPorId($conexion, $idProducto);
if ($producto === null) {
    die("<p class='mensaje error'>El producto seleccionado no existe.</p>");
}

$cantidadActual = $_SESSION['carrito'][$idProducto] ?? 0;
if ($cantidadActual + $cantidad > (int) $producto['stock']) {
    die("<p class='mensaje error'>La cantidad solicitada supera el stock disponible.</p>");
}

agregarProductoCarrito($idProducto, $cantidad);
header('Location: carrito.php?mensaje=agregado');
exit;
