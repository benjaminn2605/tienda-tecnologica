CREATE DATABASE IF NOT EXISTS tienda
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE tienda;

DROP TABLE IF EXISTS compra;
DROP TABLE IF EXISTS cliente;
DROP TABLE IF EXISTS producto;

CREATE TABLE producto (
    id_producto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    descripcion VARCHAR(255) NOT NULL,
    categoria VARCHAR(80) NOT NULL,
    precio DECIMAL(12,2) UNSIGNED NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_producto_nombre (nombre),
    INDEX idx_producto_categoria (categoria)
) ENGINE=InnoDB;

CREATE TABLE cliente (
    id_cliente INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    direccion VARCHAR(200) NOT NULL,
    creado_en TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_cliente_nombre (nombre)
) ENGINE=InnoDB;

CREATE TABLE compra (
    id_compra INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cantidad INT UNSIGNED NOT NULL,
    total DECIMAL(12,2) UNSIGNED NOT NULL,
    fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    id_producto INT UNSIGNED NOT NULL,
    id_cliente INT UNSIGNED NOT NULL,
    CONSTRAINT fk_compra_producto
        FOREIGN KEY (id_producto) REFERENCES producto(id_producto)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_compra_cliente
        FOREIGN KEY (id_cliente) REFERENCES cliente(id_cliente)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_compra_cliente (id_cliente),
    INDEX idx_compra_producto (id_producto),
    INDEX idx_compra_fecha (fecha)
) ENGINE=InnoDB;

INSERT INTO producto (nombre, descripcion, categoria, precio, stock) VALUES
('Notebook Lenovo IdeaPad', 'Notebook para estudio, trabajo y navegación diaria.', 'Laptops', 429990, 15),
('Smartphone Samsung Galaxy', 'Teléfono inteligente con cámara de alta resolución.', 'Celulares', 299990, 25),
('Audífonos Bluetooth Sony', 'Audífonos inalámbricos con conexión Bluetooth.', 'Accesorios', 59990, 40),
('Teclado Mecánico Redragon', 'Teclado mecánico retroiluminado para productividad y juegos.', 'Accesorios', 44990, 30),
('Monitor LG 24 pulgadas', 'Monitor Full HD de 24 pulgadas para escritorio.', 'Monitores', 129990, 18),
('Mouse Gamer Logitech', 'Mouse ergonómico con sensor de alta precisión.', 'Accesorios', 34990, 35);

INSERT INTO cliente (nombre, email, direccion) VALUES
('user1', 'user1iacc@example.com', 'Calle 1, Santiago'),
('user2', 'user2iacc@example.com', 'Calle 2, Santiago'),
('user3', 'user3iacc@example.com', 'Calle 3, Santiago'),
('user4', 'user4iacc@example.com', 'Calle 4, Santiago');

INSERT INTO compra (cantidad, total, fecha, id_producto, id_cliente) VALUES
(1, 429990, '2026-07-01 10:15:00', 1, 1),
(2, 119980, '2026-07-01 11:20:00', 3, 1),
(1, 34990,  '2026-07-02 09:10:00', 6, 1),
(1, 299990, '2026-07-02 12:30:00', 2, 2),
(1, 129990, '2026-07-03 15:45:00', 5, 2),
(2, 89980,  '2026-07-04 13:05:00', 4, 2),
(1, 59990,  '2026-07-05 17:25:00', 3, 3),
(1, 44990,  '2026-07-06 18:40:00', 4, 3),
(1, 429990, '2026-07-07 14:10:00', 1, 4),
(3, 104970, '2026-07-08 16:55:00', 6, 4);
