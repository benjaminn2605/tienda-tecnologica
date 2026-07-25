<?php
require_once 'conexion.php';
$sql = "SELECT co.id_compra, cl.nombre AS cliente, p.nombre AS producto, co.cantidad, co.total, co.fecha
        FROM compra co
        INNER JOIN cliente cl ON co.id_cliente = cl.id_cliente
        INNER JOIN producto p ON co.id_producto = p.id_producto
        ORDER BY co.fecha DESC, co.id_compra DESC";
$resultado = $conexion->query($sql);
$compras = $resultado->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Compras registradas</title><link rel="stylesheet" href="estilos.css"></head>
<body>
<header class="cabecera cabecera-admin"><h1>Compras registradas</h1><p>Historial administrativo de compras relacionado con clientes y productos</p></header>
<?php require 'includes/menu_admin.php'; ?>
<main class="contenedor">
    <div class="tabla-responsive"><table><thead><tr><th>ID</th><th>Cliente</th><th>Producto</th><th>Cantidad</th><th>Total</th><th>Fecha</th></tr></thead><tbody>
    <?php foreach ($compras as $compra): ?><tr><td><?= (int) $compra['id_compra'] ?></td><td><?= htmlspecialchars($compra['cliente']) ?></td><td><?= htmlspecialchars($compra['producto']) ?></td><td><?= (int) $compra['cantidad'] ?></td><td>$<?= number_format((float) $compra['total'], 0, ',', '.') ?></td><td><?= htmlspecialchars($compra['fecha']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
</main>
</body>
</html>
