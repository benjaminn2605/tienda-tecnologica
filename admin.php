<?php
require_once 'conexion.php';

function obtenerTotal(mysqli $conexion, string $sql, string $campo): float {
    $resultado = $conexion->query($sql);
    if (!$resultado) {
        die('Error al consultar el panel: ' . $conexion->error);
    }
    return (float) $resultado->fetch_assoc()[$campo];
}

$totalProductos = (int) obtenerTotal($conexion, 'SELECT COUNT(*) AS total FROM producto', 'total');
$totalClientes = (int) obtenerTotal($conexion, 'SELECT COUNT(*) AS total FROM cliente', 'total');
$totalCompras = (int) obtenerTotal($conexion, 'SELECT COUNT(*) AS total FROM compra', 'total');
$totalVentas = obtenerTotal($conexion, 'SELECT COALESCE(SUM(total), 0) AS total FROM compra', 'total');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de administración</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header class="cabecera cabecera-admin">
    <h1>Panel de administración</h1>
    <p>Gestión interna de productos, clientes, compras y reportes</p>
</header>
<?php require 'includes/menu_admin.php'; ?>
<main class="contenedor">
    <section class="seccion">
        <h2>Resumen general de la tienda</h2>
        <p>Este panel concentra las herramientas internas de gestión. Las funciones de compra permanecen separadas en el menú público.</p>
        <div class="grid-indicadores">
            <article class="tarjeta-indicador"><span class="indicador-numero"><?= $totalProductos ?></span><h3>Productos</h3><a class="boton" href="gestion_productos.php">Gestionar</a></article>
            <article class="tarjeta-indicador"><span class="indicador-numero"><?= $totalClientes ?></span><h3>Clientes</h3><a class="boton" href="gestion_clientes.php">Gestionar</a></article>
            <article class="tarjeta-indicador"><span class="indicador-numero"><?= $totalCompras ?></span><h3>Compras</h3><a class="boton" href="compras.php">Revisar</a></article>
            <article class="tarjeta-indicador"><span class="indicador-numero">$<?= number_format($totalVentas, 0, ',', '.') ?></span><h3>Ventas acumuladas</h3><a class="boton" href="consulta_avanzada.php">Ver reporte</a></article>
        </div>
    </section>
    <section class="seccion">
        <h2>Módulos administrativos</h2>
        <div class="grid-panel-admin">
            <article class="tarjeta-admin"><h3>Gestión de productos</h3><p>Registra productos y consulta precio, categoría y stock.</p><a class="boton" href="gestion_productos.php">Abrir módulo</a></article>
            <article class="tarjeta-admin"><h3>Gestión de clientes</h3><p>Registra y consulta compradores almacenados en MySQL.</p><a class="boton" href="gestion_clientes.php">Abrir módulo</a></article>
            <article class="tarjeta-admin"><h3>Historial de compras</h3><p>Muestra las compras relacionadas con clientes y productos.</p><a class="boton" href="compras.php">Abrir módulo</a></article>
            <article class="tarjeta-admin"><h3>Clientes frecuentes</h3><p>Reporte avanzado de clientes con más de dos compras.</p><a class="boton" href="consulta_avanzada.php">Abrir reporte</a></article>
        </div>
    </section>
</main>
<footer class="pie">Área administrativa · Tienda Tecnológica</footer>
</body>
</html>
