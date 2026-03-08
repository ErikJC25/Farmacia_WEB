-- Creación de la base de datos
CREATE DATABASE db_farmacia;
USE db_farmacia;

-- Tabla de Usuarios
CREATE TABLE usuarios (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    nombre_usuario VARCHAR(50) UNIQUE NOT NULL,
    contrasena_hash VARCHAR(255) NOT NULL,
    rol ENUM('Administrador', 'Personal de Ventas') NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    activo BOOLEAN DEFAULT TRUE
);

-- Tabla de Clientes (Actualizada con dirección)
CREATE TABLE clientes (
    id_cliente INT PRIMARY KEY AUTO_INCREMENT,
    nombre_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    contrasena_hash VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    direccion VARCHAR(255) NOT NULL, -- Dirección principal del cliente
    ciudad VARCHAR(100),
    provincia VARCHAR(100),
    codigo_postal VARCHAR(10),
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de Proveedores
CREATE TABLE proveedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    contacto VARCHAR(100),
    telefono VARCHAR(15),
    direccion TEXT
);

-- Tabla de Productos (Filtro para venta libre)
CREATE TABLE productos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo_producto VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    descripcion TEXT,
    tipo_clasificacion ENUM('OTC', 'Higiene', 'Salud Bucal', 'Bebé', 'Cosméticos', 'Comida al Paso', 'Mercancía General') NOT NULL,
    principio_activo VARCHAR(100),
    efectos_principales_secundarios TEXT,
    presentacion VARCHAR(100),
    ubicacion_farmacia VARCHAR(100),
    stock_actual INT DEFAULT 0,
    stock_minimo INT DEFAULT 5,
    imagen LONGBLOB,
    imagen_mime_type VARCHAR(50) NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    fecha_caducidad DATE,
    proveedor_id INT,
    es_venta_libre BOOLEAN DEFAULT FALSE,
    descuento DECIMAL(5,2) DEFAULT 0.00 CHECK (descuento >= 0 AND descuento <= 100),
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id)
);

-- Tabla de Ventas (Actualizada con opción de entrega)
CREATE TABLE ventas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT,
    usuario_id INT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10, 2) NOT NULL,
    metodo_pago ENUM('efectivo', 'tarjeta'),
    tipo_entrega ENUM('recoger', 'domicilio') NOT NULL,  -- Nuevo campo
    requiere_receta BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (cliente_id) REFERENCES clientes(id_cliente),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id_usuario)
);

-- Tabla de Detalles de Venta
CREATE TABLE detalles_venta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (venta_id) REFERENCES ventas(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- Tabla de Recetas (solo para productos restringidos)
CREATE TABLE recetas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    archivo_path VARCHAR(255) NOT NULL,
    fecha_validacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (venta_id) REFERENCES ventas(id)
);

-- Tabla de Kardex
CREATE TABLE kardex (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NULL,
    tipo_movimiento ENUM('entrada', 'salida', 'devolucion') NOT NULL,
    cantidad INT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    factura VARCHAR(50),
    proveedor_id INT NULL,
    usuario_id INT NULL,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id_usuario)
);


-- *******************************************************************
-- INSERCIONES DE DATOS INICIALES
-- *******************************************************************

-- Inserciones para la tabla 'usuarios'
INSERT INTO usuarios (nombre_usuario, contrasena_hash, rol, nombre_completo, email, activo) VALUES
('admin_root', '$2y$10$AdLrklaSy.C.piPI8Mvd5OukguUp2xGCgA0aIc44bEWPn3i2FrxwW', 'Administrador', 'Administrador General del Sistema', 'admin@farmacia.com', TRUE);


-- Inserciones para la tabla 'clientes'
-- IMPORTANTE: Reemplaza los placeholders 'TU_HASH_PHP_AQUI' con los hashes reales generados por password_hash() en PHP.
INSERT INTO clientes (nombre_completo, email, contrasena_hash, telefono, direccion, ciudad, provincia, codigo_postal, fecha_registro) VALUES
('Sofía Morales', 'sofia.morales@example.com', '$2y$10$G7Uibr8tx16rZh4qFtOxmuyr0pBxkf78l422VSCGcK3EABz/yEzx.', '0965432109', 'Calle Los Álamos 101, Urb. Sol', 'Riobamba', 'Chimborazo', '060101', '2024-01-15 10:30:00');

-- Inserciones para la tabla 'proveedores' (primero, ya que productos dependen de ellos)
INSERT INTO proveedores (nombre, contacto, telefono, direccion) VALUES
('Farmaceutica Global S.A.', 'Juan Pérez', '0991234567', 'Av. Principal 123, Quito'),
('Salud y Bienestar Cia. Ltda.', 'María García', '0987654321', 'Calle Secundaria 456, Guayaquil'),
('Distribuidora Médica del Sur', 'Carlos López', '0971122334', 'Blvd. Central 789, Cuenca');

-- Inserciones para la tabla 'productos'
INSERT INTO productos (codigo_producto, nombre, precio, descripcion, tipo_clasificacion, principio_activo, efectos_principales_secundarios, presentacion, ubicacion_farmacia, stock_actual, stock_minimo, fecha_caducidad, proveedor_id, es_venta_libre, descuento, imagen, imagen_mime_type) VALUES
('PROD001', 'Paracetamol 500mg', 2.50, 'Analgésico y antipirético para alivio del dolor y fiebre.', 'OTC', 'Paracetamol', 'Alivio del dolor, fiebre. Raro: daño hepático en dosis altas.', 'Caja x 10 tabletas', 'Estante A1', 100, 20, '2025-12-31', 1, TRUE, 5.00, NULL, NULL),
('PROD002', 'Amoxicilina 500mg', 8.75, 'Antibiótico de amplio espectro.', 'OTC', 'Amoxicilina', 'Tratamiento de infecciones bacterianas. Posible: diarrea, náuseas.', 'Caja x 14 cápsulas', 'Refrigerador B2', 50, 10, '2025-08-30', 2, FALSE, 0.00, NULL, NULL),
('PROD003', 'Crema Hidratante Facial', 15.00, 'Crema para hidratación profunda de la piel.', 'Cosméticos', 'Ácido Hialurónico', 'Hidratación, suavidad. Raro: irritación leve.', 'Pote 50ml', 'Vitrina C3', 30, 5, '2026-06-15', 3, TRUE, 10.00, NULL, NULL),
('PROD004', 'Pañales Talla M', 12.99, 'Pañales absorbentes para bebés de 5-10kg.', 'Bebé', NULL, NULL, 'Paquete x 40 unidades', 'Pasillo Bebé D4', 80, 15, '2027-01-01', 1, TRUE, 0.00, NULL, NULL),
('PROD005', 'Enjuague Bucal Menta', 5.25, 'Enjuague antiséptico para higiene bucal.', 'Salud Bucal', 'Cloruro de Cetilpiridinio', 'Elimina bacterias, aliento fresco. Posible: tinción dental temporal.', 'Botella 500ml', 'Estante E5', 60, 10, '2025-11-20', 2, TRUE, 2.50, NULL, NULL);
