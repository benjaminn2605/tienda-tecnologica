<?php
require_once 'conexion.php';
require_once 'funciones/funciones.php';

controlarExpiracionSesion();
regenerarIdSesionSeguro();
inicializarCarrito();

$busqueda = limpiarDato($_GET['busqueda'] ?? '');
$categoria = limpiarDato($_GET['categoria'] ?? '');
$productos = obtenerProductos($conexion, $busqueda, $categoria);
$categorias = obtenerCategorias($conexion);
$mensaje = '';

if (($_GET['mensaje'] ?? '') === 'sesion_expirada') {
    $mensaje = '<p class="mensaje aviso">La sesión expiró por inactividad. Se inició una nueva sesión segura.</p>';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tienda Tecnológica</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<header class="cabecera">
    <h1>Tienda Tecnológica</h1>
    <p>Catálogo dinámico conectado con PHP y MySQL</p>
</header>
<?php require 'includes/menu_publico.php'; ?>
<main class="contenedor">
    <?= $mensaje ?>
    <div class="resumen-seguridad">
        <strong>Actualización Semana 6:</strong> los productos ahora se recuperan desde MySQL, mientras que el carrito continúa protegido mediante sesiones y token CSRF.
    </div>

    <section class="seccion">
        <h2>Buscar y filtrar productos</h2>
        <form action="index.php" method="get" class="form-grid">
            <div>
                <label for="busqueda">Buscar producto</label>
                <input id="busqueda" name="busqueda" value="<?= $busqueda ?>" placeholder="Notebook, mouse, monitor...">
            </div>
            <div>
                <label for="categoria">Categoría</label>
                <select id="categoria" name="categoria">
                    <option value="">Todas las categorías</option>
                    <?php foreach ($categorias as $fila): ?>
                        <option value="<?= htmlspecialchars($fila['categoria']) ?>" <?= $categoria === $fila['categoria'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($fila['categoria']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="campo-completo acciones">
                <input type="submit" value="Buscar y filtrar">
                <a class="boton boton-secundario" href="index.php">Limpiar filtros</a>
            </div>
        </form>
    </section>

    <section class="seccion">
        <h2>Catálogo de productos</h2>
        <div class="grid-productos">
            <?php if (!$productos): ?>
                <p class="mensaje aviso">No se encontraron productos con los filtros seleccionados.</p>
            <?php endif; ?>

            <?php foreach ($productos as $producto): ?>
                <article class="tarjeta-producto">
                    <h3><?= htmlspecialchars($producto['nombre']) ?></h3>
                    <p><?= htmlspecialchars($producto['descripcion']) ?></p>
                    <p><strong>Categoría:</strong> <?= htmlspecialchars($producto['categoria']) ?></p>
                    <p class="precio">$<?= number_format((float) $producto['precio'], 0, ',', '.') ?></p>
                    <p class="stock <?= (int) $producto['stock'] === 0 ? 'sin-stock' : '' ?>">
                        Stock disponible: <?= (int) $producto['stock'] ?>
                    </p>

                    <?php if ((int) $producto['stock'] > 0): ?>
                        <form action="agregar_carrito.php" method="post">
                            <input type="hidden" name="token_csrf" value="<?= obtenerTokenCSRF() ?>">
                            <input type="hidden" name="idProducto" value="<?= (int) $producto['id_producto'] ?>">
                            <label for="cantidad_<?= (int) $producto['id_producto'] ?>">Cantidad</label>
                            <input id="cantidad_<?= (int) $producto['id_producto'] ?>" type="number" name="cantidad" min="1" max="<?= (int) $producto['stock'] ?>" value="1" required>
                            <input type="submit" value="Agregar al carrito">
                        </form>
                    <?php else: ?>
                        <p class="mensaje error">Producto temporalmente agotado.</p>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="seccion" id="pedido-especial">
        <h2>Pedido especial</h2>
        <p>Se conserva la funcionalidad desarrollada anteriormente para solicitar productos que no aparezcan en el catálogo.</p>
        <form action="procesar_pedido.php" method="post" class="form-grid">
            <input type="hidden" name="token_csrf" value="<?= obtenerTokenCSRF() ?>">
            <div class="campo-completo">
                <label for="descripcionPedido">Descripción del pedido</label>
                <textarea id="descripcionPedido" name="descripcionPedido" required></textarea>
            </div>
            <div>
                <label for="tipoPedido">Tipo de pedido</label>
                <select id="tipoPedido" name="tipoPedido" required>
                    <option value="Normal">Normal</option>
                    <option value="Express">Express</option>
                    <option value="Retiro en tienda">Retiro en tienda</option>
                </select>
            </div>
            <div>
                <label for="producto">Producto solicitado</label>
                <input id="producto" name="producto" required>
            </div>
            <div>
                <label for="unidades">Unidades</label>
                <input id="unidades" type="number" name="unidades" min="1" required>
            </div>
            <div>
                <label for="observaciones">Observaciones</label>
                <input id="observaciones" name="observaciones">
            </div>
            <div class="campo-completo"><input type="submit" value="Enviar pedido especial"></div>
        </form>
    </section>
</main>
<footer class="pie"><p>Programación Web II · Semana 6 · Integración PHP y MySQL</p><a class="enlace-administracion" href="admin.php">Acceso al panel de administración</a></footer>
</body>
</html>
