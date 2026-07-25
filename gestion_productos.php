<?php
require_once 'conexion.php';
require_once 'funciones/funciones.php';

controlarExpiracionSesion();
regenerarIdSesionSeguro();
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token_csrf'] ?? '';

    if (!validarTokenCSRF($token)) {
        $mensaje = '<p class="mensaje error">Token de seguridad inválido.</p>';
    } else {
        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $categoria = trim($_POST['categoria'] ?? '');
        $precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);
        $stock = filter_input(INPUT_POST, 'stock', FILTER_VALIDATE_INT);

        if (strlen($nombre) < 3 || strlen($descripcion) < 5 || strlen($categoria) < 3 || $precio === false || $precio <= 0 || $stock === false || $stock < 0) {
            $mensaje = '<p class="mensaje error">Revisa los datos ingresados. Todos los campos deben ser válidos.</p>';
        } else {
            $stmt = $conexion->prepare('INSERT INTO producto (nombre, descripcion, categoria, precio, stock) VALUES (?, ?, ?, ?, ?)');
            $stmt->bind_param('sssdi', $nombre, $descripcion, $categoria, $precio, $stock);

            if ($stmt->execute()) {
                $mensaje = '<p class="mensaje exito">Producto registrado correctamente en MySQL.</p>';
            } else {
                $mensaje = '<p class="mensaje error">No fue posible registrar el producto.</p>';
            }
            $stmt->close();
        }
    }
}

$productos = obtenerProductos($conexion);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Gestión de productos</title><link rel="stylesheet" href="estilos.css"><script src="validaciones.js" defer></script></head>
<body>
<header class="cabecera cabecera-admin"><h1>Gestión de productos</h1><p>Formulario HTML, validación JavaScript e inserción PHP/MySQL</p></header>
<?php require 'includes/menu_admin.php'; ?>
<main class="contenedor">
    <?= $mensaje ?>
    <section class="seccion">
        <h2>Registrar producto</h2>
        <form method="post" onsubmit="return validarProducto();" class="form-grid">
            <input type="hidden" name="token_csrf" value="<?= obtenerTokenCSRF() ?>">
            <div><label for="nombre">Nombre</label><input id="nombre" name="nombre" maxlength="120" required></div>
            <div><label for="categoria">Categoría</label><input id="categoria" name="categoria" maxlength="80" required></div>
            <div class="campo-completo"><label for="descripcion">Descripción</label><textarea id="descripcion" name="descripcion" maxlength="255" required></textarea></div>
            <div><label for="precio">Precio</label><input id="precio" type="number" name="precio" min="1" step="0.01" required></div>
            <div><label for="stock">Stock</label><input id="stock" type="number" name="stock" min="0" step="1" required></div>
            <div class="campo-completo"><input type="submit" value="Registrar producto"></div>
        </form>
    </section>
    <section class="seccion">
        <h2>Contenido de la tabla PRODUCTO</h2>
        <div class="tabla-responsive"><table><thead><tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Categoría</th><th>Precio</th><th>Stock</th></tr></thead><tbody>
        <?php foreach ($productos as $p): ?><tr><td><?= (int) $p['id_producto'] ?></td><td><?= htmlspecialchars($p['nombre']) ?></td><td><?= htmlspecialchars($p['descripcion']) ?></td><td><?= htmlspecialchars($p['categoria']) ?></td><td>$<?= number_format((float) $p['precio'], 0, ',', '.') ?></td><td><?= (int) $p['stock'] ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </section>
</main>
</body>
</html>
