'use strict';

function textoValido(valor, minimo = 2) {
    return valor.trim().length >= minimo;
}

function validarProducto() {
    const nombre = document.getElementById('nombre').value;
    const descripcion = document.getElementById('descripcion').value;
    const categoria = document.getElementById('categoria').value;
    const precio = Number(document.getElementById('precio').value);
    const stock = Number(document.getElementById('stock').value);

    if (!textoValido(nombre, 3) || !textoValido(descripcion, 5) || !textoValido(categoria, 3)) {
        alert('Completa nombre, descripción y categoría con información válida.');
        return false;
    }

    if (!Number.isFinite(precio) || precio <= 0) {
        alert('El precio debe ser mayor que cero.');
        return false;
    }

    if (!Number.isInteger(stock) || stock < 0) {
        alert('El stock debe ser un número entero igual o mayor que cero.');
        return false;
    }

    return true;
}

function validarCliente() {
    const nombre = document.getElementById('nombre').value;
    const email = document.getElementById('email').value;
    const direccion = document.getElementById('direccion').value;
    const patronEmail = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!textoValido(nombre, 3) || !textoValido(direccion, 5)) {
        alert('Ingresa un nombre y una dirección válidos.');
        return false;
    }

    if (!patronEmail.test(email.trim())) {
        alert('Ingresa un correo electrónico válido.');
        return false;
    }

    return true;
}

function validarCompra() {
    const cliente = Number(document.getElementById('id_cliente').value);

    if (!Number.isInteger(cliente) || cliente <= 0) {
        alert('Selecciona un cliente antes de confirmar la compra.');
        return false;
    }

    return confirm('¿Confirmas el registro de la compra y el descuento de stock?');
}
