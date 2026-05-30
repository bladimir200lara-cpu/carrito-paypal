DROP DATABASE IF EXISTS tienda_paypal;
CREATE DATABASE tienda_paypal;
USE tienda_paypal;

-- Tabla de productos con columna STOCK
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0, -- Nueva columna para el inventario
    imagen VARCHAR(255) DEFAULT 'https://via.placeholder.com/150'
);

-- Tabla para registrar las ventas
CREATE TABLE IF NOT EXISTS ventas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_transaccion VARCHAR(100) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    estado VARCHAR(50) NOT NULL
);

