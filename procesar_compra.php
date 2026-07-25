<?php
require_once 'conexion.php';
require_once 'funciones/funciones.php';

controlarExpiracionSesion();
regenerarIdSesionSeguro();
inicializarCarrito();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: finalizar_compra.php');
    exit;
}

$token = $_POST['token_csrf'] ?? '';
$idCliente = filter_input(INPUT_POST, 'id_cliente', FILTER_VALIDATE_INT);

if (!validarTokenCSRF($token) || !$idCliente) {
    die("<p class='mensaje error'>Solicitud inválida.</p>");
}

$detalle = obtenerDetalleCarrito($conexion);
if (!$detalle) {
    die("<p class='mensaje error'>El carrito está vacío.</p>");
}

$stmtCliente = $conexion->prepare('SELECT id_cliente, nombre FROM cliente WHERE id_cliente = ?');
$stmtCliente->bind_param('i', $idCliente);
$stmtCliente->execute();
$cliente = $stmtCliente->get_result()->fetch_assoc();
$stmtCliente->close();

if (!$cliente) {
    die("<p class='mensaje error'>El cliente seleccionado no existe.</p>");
}

$conexion->begin_transaction();

try {
    $stmtBloqueo = $conexion->prepare('SELECT nombre, precio, stock FROM producto WHERE id_producto = ? FOR UPDATE');
    $stmtCompra = $conexion->prepare('INSERT INTO compra (cantidad, total, fecha, id_producto, id_cliente) VALUES (?, ?, NOW(), ?, ?)');
    $stmtStock = $conexion->prepare('UPDATE producto SET stock = stock - ? WHERE id_producto = ?');

    foreach ($detalle as $item) {
        $idProducto = (int) $item['id_producto'];
        $cantidad = (int) $item['cantidad'];

        $stmtBloqueo->bind_param('i', $idProducto);
        $stmtBloqueo->execute();
        $productoActual = $stmtBloqueo->get_result()->fetch_assoc();

        if (!$productoActual || (int) $productoActual['stock'] < $cantidad) {
            throw new RuntimeException('Stock insuficiente para ' . ($productoActual['nombre'] ?? 'un producto') . '.');
        }

        $totalLinea = (float) $productoActual['precio'] * $cantidad;
        $stmtCompra->bind_param('idii', $cantidad, $totalLinea, $idProducto, $idCliente);
        $stmtCompra->execute();

        $stmtStock->bind_param('ii', $cantidad, $idProducto);
        $stmtStock->execute();
    }

    $stmtBloqueo->close();
    $stmtCompra->close();
    $stmtStock->close();
    $conexion->commit();
    vaciarCarrito();
    $exito = true;
    $mensaje = 'La compra fue registrada correctamente y el stock fue actualizado.';
} catch (Throwable $e) {
    $conexion->rollback();
    $exito = false;
    $mensaje = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Resultado de compra</title><link rel="stylesheet" href="estilos.css"></head>
<body>
<header class="cabecera"><h1>Resultado de la compra</h1></header>
<main class="contenedor">
    <p class="mensaje <?= $exito ? 'exito' : 'error' ?>"><?= htmlspecialchars($mensaje) ?></p>
    <?php if ($exito): ?><p><strong>Cliente:</strong> <?= htmlspecialchars($cliente['nombre']) ?></p><?php endif; ?>
    <div class="acciones"><a class="boton" href="compras.php">Ver compras registradas</a><a class="boton boton-secundario" href="index.php">Volver al catálogo</a></div>
</main>
</body>
</html>
