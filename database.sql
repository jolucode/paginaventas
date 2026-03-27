-- Crear base de datos
CREATE DATABASE IF NOT EXISTS pijamas_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE pijamas_db;

-- Tabla de administradores
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar admin por defecto (usuario: admin, password: admin123)
-- El hash se genera con: password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO admins (username, password, email) VALUES 
('admin', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe.YYr3hFZhJNnMxqKzL5vGx8kDqWZ9u6', 'admin@pijamascomfort.com');

-- Tabla de categorías
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    descripcion TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar categorías por defecto
INSERT INTO categorias (nombre, descripcion) VALUES 
('Mujer', 'Pijamas y conjuntos para mujer'),
('Hombre', 'Pijamas y conjuntos para hombre'),
('Niños', 'Pijamas infantiles'),
('Unisex', 'Pijamas para toda la familia');

-- Tabla de productos
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    categoria_id INT,
    precio DECIMAL(10, 2) NOT NULL,
    precio_anterior DECIMAL(10, 2),
    imagen VARCHAR(255),
    badge VARCHAR(50),
    stock INT DEFAULT 0,
    activo BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
);

-- Insertar productos de ejemplo
INSERT INTO productos (nombre, descripcion, categoria_id, precio, precio_anterior, badge, stock) VALUES 
('Pijama Clásica Algodón', 'Cómoda pijama de algodón 100% para noches relajantes', 1, 45.99, 59.99, 'Oferta', 50),
('Pijama Seda Premium', 'Elegante pijama de seda para una experiencia de lujo', 1, 89.99, NULL, 'Nuevo', 30),
('Conjunto Flanela Suave', 'Suave conjunto de flanela ideal para invierno', 2, 52.99, 65.99, 'Oferta', 40),
('Pijama Infantil Estrellada', 'Divertida pijama infantil con estampado de estrellas', 3, 35.99, NULL, NULL, 60),
('Bata de Noche Elegante', 'Elegante bata de noche con detalles premium', 1, 67.99, 85.99, 'Oferta', 25),
('Short y Camiseta Verano', 'Ligero conjunto para noches de verano', 2, 38.99, NULL, 'Nuevo', 45),
('Pijama Polar Invierno', 'Abrigo pijama polar para las noches más frías', 4, 72.99, NULL, 'Nuevo', 35),
('Conjunto Satín Lujo', 'Conjunto de satín de alta calidad para ocasiones especiales', 1, 95.99, 120.99, 'Premium', 20);

-- Tabla de configuraciones de la tienda
CREATE TABLE IF NOT EXISTS configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    clave VARCHAR(50) UNIQUE NOT NULL,
    valor TEXT,
    tipo VARCHAR(20) DEFAULT 'texto',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insertar configuraciones por defecto
INSERT INTO configuracion (clave, valor, tipo) VALUES 
('nombre_tienda', 'Zeda Sleepwear', 'texto'),
('email_contacto', 'zeda.pe@gmail.com', 'texto'),
('telefono_contacto', '+51 918 542 342', 'texto'),
('direccion', 'Lima, Perú', 'texto'),
('envio_gratis_minimo', '50.00', 'numero'),
('moneda', '$', 'texto');

-- Tabla de pedidos (para futura implementación)
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_nombre VARCHAR(100) NOT NULL,
    cliente_email VARCHAR(100) NOT NULL,
    cliente_telefono VARCHAR(20),
    cliente_direccion TEXT,
    total DECIMAL(10, 2) NOT NULL,
    estado ENUM('pendiente', 'procesando', 'enviado', 'entregado', 'cancelado') DEFAULT 'pendiente',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de detalles de pedido
CREATE TABLE IF NOT EXISTS pedido_detalles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE RESTRICT
);
