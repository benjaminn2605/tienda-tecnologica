<?php
require_once 'conexion.php';

$sql = "SELECT cl.id_cliente, cl.nombre, cl.email,
               COUNT(co.id_compra) AS numero_compras,
               SUM(co.total) AS monto_acumulado
        FROM cliente cl
        INNER JOIN compra co ON cl.id_cliente = co.id_cliente
        GROUP BY cl.id_cliente, cl.nombre, cl.email
        HAVING COUNT(co.id_compra) > 2
        ORDER BY numero_compras DESC, monto_acumulado DESC";

$resultado = $conexion->query($sql);
$clientesFrecuentes = $resultado->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Consulta avanzada</title><link rel="stylesheet" href="estilos.css"></head>
<body>
<header class="cabecera cabecera-admin"><h1>Reporte de clientes frecuentes</h1><p>Clientes que registran más de dos operaciones de compra</p></header>
<?php require 'includes/menu_admin.php'; ?>
<main class="contenedor">
    <div class="resumen-seguridad"><strong>Consulta aplicada:</strong> se relacionan CLIENTE y COMPRA, se agrupan los registros por cliente y se filtran los grupos cuyo número de compras es superior a dos.</div>
    <?php if (!$clientesFrecuentes): ?>
        <p class="mensaje aviso">Actualmente no existen clientes con más de dos compras.</p>
    <?php else: ?>
        <div class="tabla-responsive"><table><thead><tr><th>ID</th><th>Cliente</th><th>Email</th><th>N.º de compras</th><th>Monto acumulado</th></tr></thead><tbody>
        <?php foreach ($clientesFrecuentes as $cliente): ?><tr><td><?= (int) $cliente['id_cliente'] ?></td><td><?= htmlspecialchars($cliente['nombre']) ?></td><td><?= htmlspecialchars($cliente['email']) ?></td><td><?= (int) $cliente['numero_compras'] ?></td><td>$<?= number_format((float) $cliente['monto_acumulado'], 0, ',', '.') ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
    <?php endif; ?>
</main>
</body>
</html>
