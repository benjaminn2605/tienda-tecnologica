<?php
require_once 'funciones/funciones.php';
controlarExpiracionSesion();
regenerarIdSesionSeguro();
vaciarCarrito();
header('Location: carrito.php');
exit;
