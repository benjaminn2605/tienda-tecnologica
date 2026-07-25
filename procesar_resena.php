<?php
require_once 'funciones/funciones.php';
controlarExpiracionSesion();
regenerarIdSesionSeguro();
$resultado = '<p class="mensaje error">No se recibieron datos.</p>';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token_csrf'] ?? '';
    if (!validarTokenCSRF($token)) {
        $resultado = '<p class="mensaje error">Token CSRF inválido.</p>';
    } else {
        $producto = limpiarDato($_POST['producto'] ?? '');
        $calificacion = filter_input(INPUT_POST, 'calificacion', FILTER_VALIDATE_INT);
        $comentario = limpiarDato($_POST['comentario'] ?? '');
        $resultado = registrarResena($producto, (int) $calificacion, $comentario);
    }
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Resultado de reseña</title><link rel="stylesheet" href="estilos.css"></head><body><header class="cabecera"><h1>Resultado de la reseña</h1></header><main class="contenedor"><?= $resultado ?><a class="boton boton-secundario" href="index.php">Volver al inicio</a></main></body></html>
