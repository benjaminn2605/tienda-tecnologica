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
        $email = trim($_POST['email'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');

        if (strlen($nombre) < 3 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($direccion) < 5) {
            $mensaje = '<p class="mensaje error">Ingresa nombre, correo y dirección válidos.</p>';
        } else {
            $stmt = $conexion->prepare('INSERT INTO cliente (nombre, email, direccion) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $nombre, $email, $direccion);

            if ($stmt->execute()) {
                $mensaje = '<p class="mensaje exito">Cliente registrado correctamente en MySQL.</p>';
            } elseif ($conexion->errno === 1062) {
                $mensaje = '<p class="mensaje error">El correo electrónico ya se encuentra registrado.</p>';
            } else {
                $mensaje = '<p class="mensaje error">No fue posible registrar el cliente.</p>';
            }
            $stmt->close();
        }
    }
}

$resultado = $conexion->query('SELECT id_cliente, nombre, email, direccion FROM cliente ORDER BY id_cliente ASC');
$clientes = $resultado->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Gestión de clientes</title><link rel="stylesheet" href="estilos.css"><script src="validaciones.js" defer></script></head>
<body>
<header class="cabecera cabecera-admin"><h1>Gestión de clientes</h1><p>Registro estructurado y persistente de compradores</p></header>
<?php require 'includes/menu_admin.php'; ?>
<main class="contenedor">
    <?= $mensaje ?>
    <section class="seccion">
        <h2>Registrar cliente</h2>
        <form method="post" onsubmit="return validarCliente();" class="form-grid">
            <input type="hidden" name="token_csrf" value="<?= obtenerTokenCSRF() ?>">
            <div><label for="nombre">Nombre completo</label><input id="nombre" name="nombre" maxlength="120" required></div>
            <div><label for="email">Correo electrónico</label><input id="email" type="email" name="email" maxlength="150" required></div>
            <div class="campo-completo"><label for="direccion">Dirección</label><input id="direccion" name="direccion" maxlength="200" required></div>
            <div class="campo-completo"><input type="submit" value="Registrar cliente"></div>
        </form>
    </section>
    <section class="seccion">
        <h2>Contenido de la tabla CLIENTE</h2>
        <div class="tabla-responsive"><table><thead><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Dirección</th></tr></thead><tbody>
        <?php foreach ($clientes as $c): ?><tr><td><?= (int) $c['id_cliente'] ?></td><td><?= htmlspecialchars($c['nombre']) ?></td><td><?= htmlspecialchars($c['email']) ?></td><td><?= htmlspecialchars($c['direccion']) ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
    </section>
</main>
</body>
</html>
