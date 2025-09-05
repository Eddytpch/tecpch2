CREATE DATABASE tecpc_db;
USE tecpc_db;

-- Tabla para categorías de productos
CREATE TABLE categorias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT
);

-- Tabla para productos
CREATE TABLE productos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    precio_soles DECIMAL(10,2) NOT NULL,
    precio_dolares DECIMAL(10,2) NOT NULL,
    categoria_id INT,
    imagen VARCHAR(255),
    destacado BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Tabla para mensajes de contacto
CREATE TABLE contactos (
   id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    servicio VARCHAR(50),
    asunto VARCHAR(255),
    mensaje TEXT,
    descripcion TEXT,
    tipo_problema VARCHAR(100),
    equipo VARCHAR(100),
    tipo_instalacion VARCHAR(100),
    ambito VARCHAR(100),
    tipo_asesoria VARCHAR(100),
    presupuesto VARCHAR(100),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar categorías
INSERT INTO categorias (nombre, descripcion) VALUES
('Componentes', 'Componentes de computadora'),
('PC', 'Computadoras de escritorio'),
('Laptops', 'Laptops y notebooks'),
('Periféricos', 'Teclados, mouse, etc.'),
('Impresoras', 'Impresoras y multifuncionales'),
('Suministros', 'Toner, tinta, papel'),
('Redes', 'Equipos de networking'),
('Monitores', 'Monitores y pantallas'),
('Licencias', 'Software y licencias'),
('Smartphone', 'Teléfonos inteligentes');

-- Insertar algunos productos de ejemplo
INSERT INTO productos (nombre, descripcion, precio_soles, precio_dolares, categoria_id, destacado) VALUES
('Laptop Gamer Nitro 5', 'Laptop gaming con procesador Intel i7, 16GB RAM, RTX 3060', 4299.00, 1149.00, 3, TRUE),
('PC Gamer Ryzen 5', 'PC gaming con Ryzen 5 5600X, 16GB RAM, RX 6700 XT', 3899.00, 1049.00, 2, TRUE),
('RTX 4070 Ti', 'Tarjeta gráfica NVIDIA RTX 4070 Ti 12GB GDDR6X', 3199.00, 859.00, 1, TRUE),
('Monitor LG 27" 4K', 'Monitor LG 27 pulgadas resolución 4K UHD IPS', 1299.00, 349.00, 8, FALSE),
('Teclado Mecánico Redragon', 'Teclado mecánico Redragon Kumara RGB', 199.00, 53.00, 4, FALSE);