<?php
require_once 'funciones/funciones.php';
require_once 'clases/Pedido.php';

controlarExpiracionSesion();
regenerarIdSesionSeguro();
$resultado = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token_csrf'] ?? '';

    if (!validarTokenCSRF($token)) {
        $resultado = '<p class="mensaje error">Token CSRF inválido.</p>';
    } else {
        $descripcion = limpiarDato($_POST['descripcionPedido'] ?? '');
        $tipo = limpiarDato($_POST['tipoPedido'] ?? '');
        $producto = limpiarDato($_POST['producto'] ?? '');
        $unidades = filter_input(INPUT_POST, 'unidades', FILTER_VALIDATE_INT);
        $observaciones = limpiarDato($_POST['observaciones'] ?? '');

        if ($descripcion === '' || $tipo === '' || $producto === '' || !$unidades || $unidades <= 0) {
            $resultado = '<p class="mensaje error">Completa correctamente los datos del pedido.</p>';
        } else {
            $_SESSION['pedido'] = compact('descripcion', 'tipo', 'producto', 'unidades', 'observaciones');
            $pedido = new Pedido($descripcion, $tipo, $producto, $unidades, $observaciones);
            $resultado = $pedido->mostrarPedido();
            $resultado .= '<p><strong>Total referencial:</strong> $' . number_format($pedido->calcularTotalReferencial(), 0, ',', '.') . '</p>';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Pedido especial</title><link rel="stylesheet" href="estilos.css"></head>
<body><header class="cabecera"><h1>Resultado del pedido especial</h1></header><main class="contenedor"><?= $resultado ?><div class="acciones"><a class="boton" href="buscar_pedido.php">Buscar pedido</a><a class="boton boton-secundario" href="index.php">Volver al catálogo</a></div></main></body></html>
