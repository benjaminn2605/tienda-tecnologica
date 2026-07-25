<?php
require_once 'conexion.php';
require_once 'funciones/funciones.php';

$productos = obtenerProductos($conexion);
$productoConsultado = null;

if (isset($_GET['id_producto'])) {
    $idProducto = filter_input(INPUT_GET, 'id_producto', FILTER_VALIDATE_INT);
    if ($idProducto) {
        $productoConsultado = obtenerProductoPorId($conexion, $idProducto);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Disponibilidad</title><link rel="stylesheet" href="estilos.css"></head>
<body>
<header class="cabecera"><h1>Disponibilidad de productos</h1><p>Consulta de stock requerida para mejorar la experiencia de compra</p></header>
<?php require 'includes/menu_publico.php'; ?>
<main class="contenedor">
    <form method="get">
        <label for="id_producto">Selecciona un producto</label>
        <select id="id_producto" name="id_producto" required>
            <option value="">Seleccione</option>
            <?php foreach ($productos as $producto): ?><option value="<?= (int) $producto['id_producto'] ?>"><?= htmlspecialchars($producto['nombre']) ?></option><?php endforeach; ?>
        </select>
        <input type="submit" value="Consultar disponibilidad">
    </form>

    <?php if ($productoConsultado): ?>
        <article class="tarjeta-producto">
            <h2><?= htmlspecialchars($productoConsultado['nombre']) ?></h2>
            <p><?= htmlspecialchars($productoConsultado['descripcion']) ?></p>
            <p><strong>Precio:</strong> $<?= number_format((float) $productoConsultado['precio'], 0, ',', '.') ?></p>
            <p class="stock <?= (int) $productoConsultado['stock'] === 0 ? 'sin-stock' : '' ?>"><strong>Stock disponible:</strong> <?= (int) $productoConsultado['stock'] ?></p>
        </article>
    <?php endif; ?>
</main>
</body>
</html>
