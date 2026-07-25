<?php
require_once 'funciones/funciones.php';
controlarExpiracionSesion();
regenerarIdSesionSeguro();
$producto = limpiarDato($_GET['producto'] ?? '');
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Reseña</title><link rel="stylesheet" href="estilos.css"></head>
<body><header class="cabecera"><h1>Calificación del producto</h1></header><?php require 'includes/menu_publico.php'; ?><main class="contenedor"><form action="procesar_resena.php" method="post"><input type="hidden" name="token_csrf" value="<?= obtenerTokenCSRF() ?>"><label for="producto">Producto comprado</label><input id="producto" name="producto" value="<?= $producto ?>" required><label for="calificacion">Calificación</label><select id="calificacion" name="calificacion" required><option value="">Seleccione</option><option value="1">1 estrella</option><option value="2">2 estrellas</option><option value="3">3 estrellas</option><option value="4">4 estrellas</option><option value="5">5 estrellas</option></select><label for="comentario">Comentario</label><textarea id="comentario" name="comentario" required></textarea><input type="submit" value="Enviar reseña"></form></main></body></html>
