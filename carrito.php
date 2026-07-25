<?php
require_once 'conexion.php';
require_once 'funciones/funciones.php';

controlarExpiracionSesion();
regenerarIdSesionSeguro();
inicializarCarrito();

$detalle = obtenerDetalleCarrito($conexion);
$total = calcularTotalCarrito($conexion);
$mensaje = '';

if (($_GET['mensaje'] ?? '') === 'agregado') {
    $mensaje = '<p class="mensaje exito">Producto agregado correctamente al carrito.</p>';
} elseif (($_GET['mensaje'] ?? '') === 'eliminado') {
    $mensaje = '<p class="mensaje exito">Producto eliminado correctamente del carrito.</p>';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de compra</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header class="cabecera"><h1>Carrito de compra</h1><p>Resumen temporal administrado mediante sesiones PHP</p></header>
<?php require 'includes/menu_publico.php'; ?>
<main class="contenedor">
    <?= $mensaje ?>
    <?php if (!$detalle): ?>
        <p class="mensaje aviso">El carrito está vacío.</p>
        <a class="boton" href="index.php">Volver al catálogo</a>
    <?php else: ?>
        <div class="tabla-responsive">
            <table>
                <thead><tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th>Acción</th></tr></thead>
                <tbody>
                <?php foreach ($detalle as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['nombre']) ?></td>
                        <td><?= htmlspecialchars($item['categoria']) ?></td>
                        <td>$<?= number_format((float) $item['precio'], 0, ',', '.') ?></td>
                        <td><?= (int) $item['cantidad'] ?></td>
                        <td>$<?= number_format((float) $item['subtotal'], 0, ',', '.') ?></td>
                        <td><a class="boton boton-peligro" href="eliminar_carrito.php?id=<?= (int) $item['id_producto'] ?>">Eliminar</a></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <p class="total">Total: $<?= number_format($total, 0, ',', '.') ?></p>
        <div class="acciones">
            <a class="boton" href="finalizar_compra.php">Continuar al pago</a>
            <a class="boton boton-peligro" href="vaciar_carrito.php">Vaciar carrito</a>
            <a class="boton boton-secundario" href="index.php">Seguir comprando</a>
        </div>
    <?php endif; ?>
</main>
</body>
</html>
