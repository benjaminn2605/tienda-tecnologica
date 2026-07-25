<?php
require_once 'conexion.php';
require_once 'funciones/funciones.php';

controlarExpiracionSesion();
regenerarIdSesionSeguro();
inicializarCarrito();

$detalle = obtenerDetalleCarrito($conexion);
$total = calcularTotalCarrito($conexion);
$resultadoClientes = $conexion->query('SELECT id_cliente, nombre, email FROM cliente ORDER BY nombre ASC');
$clientes = $resultadoClientes->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Finalizar compra</title><link rel="stylesheet" href="estilos.css"><script src="validaciones.js" defer></script></head>
<body>
<header class="cabecera"><h1>Finalizar compra</h1><p>Registro transaccional de compras y actualización de stock</p></header>
<?php require 'includes/menu_publico.php'; ?>
<main class="contenedor">
<?php if (!$detalle): ?>
    <p class="mensaje aviso">No existen productos en el carrito.</p>
<?php elseif (!$clientes): ?>
    <p class="mensaje aviso">Debes registrar al menos un cliente antes de finalizar la compra.</p>
    <a class="boton" href="gestion_clientes.php">Registrar cliente</a>
<?php else: ?>
    <section class="seccion">
        <h2>Resumen</h2>
        <div class="tabla-responsive"><table><thead><tr><th>Producto</th><th>Cantidad</th><th>Subtotal</th></tr></thead><tbody>
        <?php foreach ($detalle as $item): ?><tr><td><?= htmlspecialchars($item['nombre']) ?></td><td><?= (int) $item['cantidad'] ?></td><td>$<?= number_format((float) $item['subtotal'], 0, ',', '.') ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
        <p class="total">Total: $<?= number_format($total, 0, ',', '.') ?></p>
    </section>
    <section class="seccion">
        <h2>Seleccionar cliente</h2>
        <form action="procesar_compra.php" method="post" onsubmit="return validarCompra();">
            <input type="hidden" name="token_csrf" value="<?= obtenerTokenCSRF() ?>">
            <label for="id_cliente">Cliente que realiza la compra</label>
            <select id="id_cliente" name="id_cliente" required>
                <option value="">Seleccione un cliente</option>
                <?php foreach ($clientes as $cliente): ?>
                    <option value="<?= (int) $cliente['id_cliente'] ?>"><?= htmlspecialchars($cliente['nombre']) ?> — <?= htmlspecialchars($cliente['email']) ?></option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Confirmar y registrar compra">
        </form>
    </section>
<?php endif; ?>
</main>
</body>
</html>
