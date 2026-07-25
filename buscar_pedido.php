<?php
require_once 'funciones/funciones.php';
require_once 'clases/Pedido.php';
controlarExpiracionSesion();
regenerarIdSesionSeguro();
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productoBuscado = limpiarDato($_POST['productoBuscado'] ?? '');

    if (isset($_SESSION['pedido'])) {
        $d = $_SESSION['pedido'];
        $pedido = new Pedido($d['descripcion'], $d['tipo'], $d['producto'], (int) $d['unidades'], $d['observaciones']);
        $resultado = $pedido->buscarPorProducto($productoBuscado);
    } else {
        $resultado = '<p class="mensaje aviso">Primero debes registrar un pedido especial desde el catálogo.</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Buscar pedido</title><link rel="stylesheet" href="estilos.css"></head>
<body><header class="cabecera"><h1>Búsqueda de pedido especial</h1></header><?php require 'includes/menu_publico.php'; ?><main class="contenedor"><form method="post"><label for="productoBuscado">Producto solicitado</label><input id="productoBuscado" name="productoBuscado" required><input type="submit" value="Buscar pedido"></form><?= $resultado ?></main></body></html>
