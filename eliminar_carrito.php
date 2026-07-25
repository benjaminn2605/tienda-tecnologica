<?php
require_once 'funciones/funciones.php';
controlarExpiracionSesion();
regenerarIdSesionSeguro();
inicializarCarrito();

$idProducto = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($idProducto) {
    eliminarProductoCarrito($idProducto);
}
header('Location: carrito.php?mensaje=eliminado');
exit;
