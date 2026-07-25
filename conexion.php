<?php
/*
| CONEXIÓN CENTRALIZADA A MYSQL
|--------------------------------------------------------------------------
| En XAMPP, el usuario habitual es root y la contraseña suele estar vacía.
| En producción se debe utilizar un usuario exclusivo y una contraseña segura.
*/

$servidor = 'localhost';
$usuario = 'root';
$password = '';
$baseDatos = 'tienda';

$conexion = new mysqli($servidor, $usuario, $password, $baseDatos);

if ($conexion->connect_error) {
    die('Error de conexión con MySQL: ' . $conexion->connect_error);
}

if (!$conexion->set_charset('utf8mb4')) {
    die('No fue posible configurar UTF-8: ' . $conexion->error);
}