<?php
require_once 'conexion.php';
require_once 'funciones/funciones.php';

controlarExpiracionSesion();
regenerarIdSesionSeguro();

$mensaje = '';

/* =========================================================
   REGISTRO DE CLIENTES
   ========================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token_csrf'] ?? '';

    if (!validarTokenCSRF($token)) {
        $mensaje = '<p class="mensaje error">Token de seguridad inválido.</p>';
    } else {
        $nombre = trim($_POST['nombre'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');

        if (
            strlen($nombre) < 3 ||
            !filter_var($email, FILTER_VALIDATE_EMAIL) ||
            strlen($direccion) < 5
        ) {
            $mensaje = '<p class="mensaje error">Ingresa nombre, correo y dirección válidos.</p>';
        } else {
            /*
             * Se utiliza una consulta preparada para evitar
             * la inyección SQL al registrar nuevos clientes.
             */
            $stmt = $conexion->prepare(
                'INSERT INTO cliente (nombre, email, direccion)
                 VALUES (?, ?, ?)'
            );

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

/* =========================================================
   NUEVA FUNCIONALIDAD: BÚSQUEDA DE CLIENTES
   ========================================================= */

/*
 * Se obtiene el texto ingresado desde la URL.
 * Al utilizar GET, la búsqueda queda visible en la dirección
 * del navegador y puede repetirse fácilmente.
 */
$busqueda = limpiarDato($_GET['busqueda'] ?? '');

/*
 * Si el usuario escribe una búsqueda, se filtran los clientes
 * cuyo nombre o correo contengan el texto ingresado.
 */
if ($busqueda !== '') {
    $textoBusqueda = '%' . $busqueda . '%';

    /*
     * Se utiliza una consulta preparada para evitar que el
     * contenido ingresado se interprete como código SQL.
     */
    $stmtBusqueda = $conexion->prepare(
        'SELECT id_cliente, nombre, email, direccion
         FROM cliente
         WHERE nombre LIKE ? OR email LIKE ?
         ORDER BY id_cliente ASC'
    );

    $stmtBusqueda->bind_param(
        'ss',
        $textoBusqueda,
        $textoBusqueda
    );

    $stmtBusqueda->execute();

    $resultado = $stmtBusqueda->get_result();
    $clientes = $resultado->fetch_all(MYSQLI_ASSOC);

    $stmtBusqueda->close();
} else {
    /*
     * Si no existe una búsqueda, se muestran todos los clientes.
     */
    $resultado = $conexion->query(
        'SELECT id_cliente, nombre, email, direccion
         FROM cliente
         ORDER BY id_cliente ASC'
    );

    $clientes = $resultado->fetch_all(MYSQLI_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestión de clientes</title>

    <link rel="stylesheet" href="estilos.css">

    <script src="validaciones.js" defer></script>
</head>

<body>

<header class="cabecera cabecera-admin">
    <h1>Gestión de clientes</h1>
    <p>Registro, búsqueda y consulta de compradores almacenados en MySQL</p>
</header>

<?php require 'includes/menu_admin.php'; ?>

<main class="contenedor">

    <?= $mensaje ?>

    <section class="seccion">
        <h2>Registrar cliente</h2>

        <form
            method="post"
            onsubmit="return validarCliente();"
            class="form-grid"
        >
            <input
                type="hidden"
                name="token_csrf"
                value="<?= obtenerTokenCSRF() ?>"
            >

            <div>
                <label for="nombre">Nombre completo</label>

                <input
                    id="nombre"
                    name="nombre"
                    maxlength="120"
                    required
                >
            </div>

            <div>
                <label for="email">Correo electrónico</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    maxlength="150"
                    required
                >
            </div>

            <div class="campo-completo">
                <label for="direccion">Dirección</label>

                <input
                    id="direccion"
                    name="direccion"
                    maxlength="200"
                    required
                >
            </div>

            <div class="campo-completo">
                <input
                    type="submit"
                    value="Registrar cliente"
                >
            </div>
        </form>
    </section>

    <!-- =====================================================
         NUEVO FORMULARIO DE BÚSQUEDA
         ===================================================== -->
    <section class="seccion">
        <h2>Buscar clientes</h2>

        <p>
            Ingresa el nombre o correo electrónico del cliente
            que deseas consultar.
        </p>

        <form
            action="gestion_clientes.php"
            method="get"
            class="form-grid"
        >
            <div class="campo-completo">
                <label for="busqueda">Nombre o correo electrónico</label>

                <input
                    id="busqueda"
                    name="busqueda"
                    value="<?= htmlspecialchars($busqueda) ?>"
                    placeholder="Ejemplo: Juan o usuario@example.com"
                >
            </div>

            <div class="campo-completo acciones">
                <input
                    type="submit"
                    value="Buscar cliente"
                >

                <a
                    class="boton boton-secundario"
                    href="gestion_clientes.php"
                >
                    Mostrar todos
                </a>
            </div>
        </form>
    </section>

    <section class="seccion">
        <h2>
            <?= $busqueda !== ''
                ? 'Resultados de la búsqueda'
                : 'Contenido de la tabla CLIENTE'
            ?>
        </h2>

        <?php if ($busqueda !== ''): ?>
            <div class="resumen-seguridad">
                <strong>Búsqueda aplicada:</strong>
                <?= htmlspecialchars($busqueda) ?>
            </div>
        <?php endif; ?>

        <?php if (!$clientes): ?>

            <p class="mensaje aviso">
                No se encontraron clientes que coincidan con la búsqueda.
            </p>

        <?php else: ?>

            <div class="tabla-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Email</th>
                            <th>Dirección</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($clientes as $cliente): ?>
                            <tr>
                                <td>
                                    <?= (int) $cliente['id_cliente'] ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cliente['nombre']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cliente['email']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($cliente['direccion']) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

        <?php endif; ?>
    </section>

</main>

</body>
</html>