<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function controlarExpiracionSesion(int $tiempoMaximo = 1800): void
{
    if (isset($_SESSION['ultimo_acceso']) && time() - $_SESSION['ultimo_acceso'] > $tiempoMaximo) {
        session_unset();
        session_destroy();
        header('Location: index.php?mensaje=sesion_expirada');
        exit;
    }

    $_SESSION['ultimo_acceso'] = time();
}

function regenerarIdSesionSeguro(int $intervalo = 300): void
{
    if (!isset($_SESSION['ultimo_regenerado']) || time() - $_SESSION['ultimo_regenerado'] > $intervalo) {
        session_regenerate_id(true);
        $_SESSION['ultimo_regenerado'] = time();
    }
}

function limpiarDato(string $dato): string
{
    return htmlspecialchars(stripslashes(trim($dato)), ENT_QUOTES, 'UTF-8');
}

function obtenerTokenCSRF(): string
{
    if (empty($_SESSION['token_csrf'])) {
        $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['token_csrf'];
}

function validarTokenCSRF(string $token): bool
{
    return isset($_SESSION['token_csrf']) && hash_equals($_SESSION['token_csrf'], $token);
}

function inicializarCarrito(): void
{
    if (!isset($_SESSION['carrito'])) {
        $_SESSION['carrito'] = [];
    }
}

function obtenerProductos(mysqli $conexion, string $busqueda = '', string $categoria = ''): array
{
    $sql = 'SELECT id_producto, nombre, descripcion, categoria, precio, stock FROM producto WHERE 1=1';
    $tipos = '';
    $parametros = [];

    if ($busqueda !== '') {
        $sql .= ' AND (nombre LIKE ? OR descripcion LIKE ?)';
        $textoBusqueda = '%' . $busqueda . '%';
        $tipos .= 'ss';
        $parametros[] = $textoBusqueda;
        $parametros[] = $textoBusqueda;
    }

    if ($categoria !== '') {
        $sql .= ' AND categoria = ?';
        $tipos .= 's';
        $parametros[] = $categoria;
    }

    $sql .= ' ORDER BY nombre ASC';
    $stmt = $conexion->prepare($sql);

    if ($tipos !== '') {
        $stmt->bind_param($tipos, ...$parametros);
    }

    $stmt->execute();
    $resultado = $stmt->get_result();
    $productos = $resultado->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $productos;
}

function obtenerProductoPorId(mysqli $conexion, int $idProducto): ?array
{
    $stmt = $conexion->prepare(
        'SELECT id_producto, nombre, descripcion, categoria, precio, stock FROM producto WHERE id_producto = ?'
    );
    $stmt->bind_param('i', $idProducto);
    $stmt->execute();
    $resultado = $stmt->get_result();
    $producto = $resultado->fetch_assoc();
    $stmt->close();

    return $producto ?: null;
}

function obtenerCategorias(mysqli $conexion): array
{
    $resultado = $conexion->query('SELECT DISTINCT categoria FROM producto ORDER BY categoria ASC');
    return $resultado->fetch_all(MYSQLI_ASSOC);
}

function agregarProductoCarrito(int $idProducto, int $cantidad): void
{
    inicializarCarrito();
    $_SESSION['carrito'][$idProducto] = ($_SESSION['carrito'][$idProducto] ?? 0) + $cantidad;
}

function eliminarProductoCarrito(int $idProducto): void
{
    inicializarCarrito();
    unset($_SESSION['carrito'][$idProducto]);
}

function vaciarCarrito(): void
{
    $_SESSION['carrito'] = [];
}

function obtenerDetalleCarrito(mysqli $conexion): array
{
    inicializarCarrito();
    $detalle = [];

    foreach ($_SESSION['carrito'] as $idProducto => $cantidad) {
        $producto = obtenerProductoPorId($conexion, (int) $idProducto);

        if ($producto !== null) {
            $producto['cantidad'] = (int) $cantidad;
            $producto['subtotal'] = (float) $producto['precio'] * (int) $cantidad;
            $detalle[] = $producto;
        }
    }

    return $detalle;
}

function calcularTotalCarrito(mysqli $conexion): float
{
    $total = 0;

    foreach (obtenerDetalleCarrito($conexion) as $item) {
        $total += $item['subtotal'];
    }

    return $total;
}

function registrarResena(string $producto, int $calificacion, string $comentario): string
{
    if ($calificacion < 1 || $calificacion > 5) {
        return "<p class='error'>La calificación debe estar entre 1 y 5 estrellas.</p>";
    }

    return "
        <div class='mensaje exito'>
            <h2>Reseña registrada correctamente</h2>
            <p><strong>Producto:</strong> {$producto}</p>
            <p><strong>Calificación:</strong> {$calificacion} estrella(s)</p>
            <p><strong>Comentario:</strong> {$comentario}</p>
        </div>
    ";
}
