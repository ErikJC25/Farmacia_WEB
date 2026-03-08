-- Creación de la base de datos
CREATE DATABASE IF NOT EXISTS db_farmacia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Usar la base de datos recién creada
USE db_farmacia;

-- Tabla para gestionar usuarios (personal de la farmacia)
CREATE TABLE IF NOT EXISTS usuarios (
    id_usuario INT PRIMARY KEY AUTO_INCREMENT,
    nombre_usuario VARCHAR(50) UNIQUE NOT NULL,
    contrasena_hash VARCHAR(255) NOT NULL,
    rol ENUM('Administrador', 'Personal de Ventas') NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE,
    activo BOOLEAN DEFAULT TRUE
);

-- Tabla para el registro de auditoría de acciones del usuario
CREATE TABLE IF NOT EXISTS auditoria (
    id_auditoria INT PRIMARY KEY AUTO_INCREMENT,
    id_usuario INT,
    fecha_hora DATETIME DEFAULT CURRENT_TIMESTAMP,
    accion VARCHAR(255) NOT NULL,
    detalles TEXT,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- Tabla para gestionar proveedores
CREATE TABLE IF NOT EXISTS proveedores (
    id_proveedor INT PRIMARY KEY AUTO_INCREMENT,
    nombre_empresa VARCHAR(100) UNIQUE NOT NULL,
    ruc VARCHAR(20) UNIQUE,
    persona_contacto VARCHAR(100),
    telefono VARCHAR(20),
    email VARCHAR(100),
    direccion VARCHAR(255)
);

-- Tabla para la información detallada de productos/medicamentos
CREATE TABLE IF NOT EXISTS productos (
    id_producto INT PRIMARY KEY AUTO_INCREMENT,
    codigo_producto VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    descripcion TEXT,
    tipo_clasificacion ENUM('OTC', 'Con Receta', 'Higiene', 'Salud Bucal', 'Bebé', 'Cosméticos', 'Comida al Paso', 'Mercancía General') NOT NULL,
    principio_activo VARCHAR(100),
    efectos_principales_secundarios TEXT,
    presentacion VARCHAR(100),
    ubicacion_farmacia VARCHAR(100),
    stock_actual INT DEFAULT 0, -- Stock total de todas las unidades de todos los lotes
    stock_minimo INT DEFAULT 5,
    imagen LONGBLOB, -- ¡MODIFICADO! Almacena la imagen binaria directamente
    imagen_mime_type VARCHAR(50) NULL,
    fecha_creacion DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Tabla para gestionar lotes de productos (para caducidad y trazabilidad)
CREATE TABLE IF NOT EXISTS lotes_productos (
    id_lote INT PRIMARY KEY AUTO_INCREMENT,
    id_producto INT,
    numero_lote VARCHAR(50) NOT NULL,
    cantidad_ingresada INT NOT NULL, -- Cantidad original en este lote
    cantidad_actual INT NOT NULL, -- Stock actual de este lote específico
    fecha_caducidad DATE NOT NULL,
    fecha_ingreso_lote DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_proveedor_fk INT, -- Opcional, pero útil para el kardex
    numero_factura_ingreso VARCHAR(100),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
    FOREIGN KEY (id_proveedor_fk) REFERENCES proveedores(id_proveedor)
);

-- Tabla para gestionar clientes (usuarios de la tienda en línea)
CREATE TABLE IF NOT EXISTS clientes (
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

-- Tabla para registrar ventas (ahora con referencia al cliente)
CREATE TABLE IF NOT EXISTS ventas (
    id_venta INT PRIMARY KEY AUTO_INCREMENT,
    fecha_venta DATETIME DEFAULT CURRENT_TIMESTAMP,
    total_venta DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    iva DECIMAL(10,2) NOT NULL,
    descuento_aplicado DECIMAL(10,2) DEFAULT 0.00,
    metodo_pago VARCHAR(50),
    id_usuario_vendedor INT, -- Vendedor interno de la farmacia
    id_cliente_fk INT, -- Cliente registrado que realizó la venta (NULL para ventas sin registro)
    datos_cliente_ruc VARCHAR(20),
    datos_cliente_nombre VARCHAR(100),
    datos_cliente_direccion_factura VARCHAR(255),
    datos_cliente_email VARCHAR(100),
    es_consumidor_final BOOLEAN DEFAULT FALSE,
    direccion_envio VARCHAR(255), -- Dirección específica para enviar el pedido (para ventas en línea o a domicilio)
    observaciones_envio TEXT, -- Notas sobre el envío
    FOREIGN KEY (id_usuario_vendedor) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_cliente_fk) REFERENCES clientes(id_cliente)
);

-- Tabla para los detalles de cada venta
CREATE TABLE IF NOT EXISTS detalle_venta (
    id_detalle_venta INT PRIMARY KEY AUTO_INCREMENT,
    id_venta INT,
    id_producto INT,
    id_lote INT, -- Para deducir del lote correcto
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal_item DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
    FOREIGN KEY (id_lote) REFERENCES lotes_productos(id_lote)
);

-- Tabla para el historial de movimientos de stock (Kardex)
CREATE TABLE IF NOT EXISTS kardex_movimientos (
    id_kardex INT PRIMARY KEY AUTO_INCREMENT,
    id_producto INT,
    id_lote INT,
    fecha_movimiento DATETIME DEFAULT CURRENT_TIMESTAMP,
    tipo_movimiento ENUM('Entrada', 'Salida por Venta', 'Salida por Devolución Proveedor', 'Ajuste') NOT NULL,
    cantidad INT NOT NULL,
    stock_anterior_lote INT, -- Stock del lote antes del movimiento
    stock_despues_lote INT, -- Stock del lote después del movimiento
    referencia_id INT, -- Puede ser id_venta, id_devolucion, id_proveedor (para entradas)
    detalles TEXT, -- Descripción adicional del movimiento
    id_usuario_responsable INT, -- Quién realizó el movimiento (personal de farmacia)
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
    FOREIGN KEY (id_lote) REFERENCES lotes_productos(id_lote),
    FOREIGN KEY (id_usuario_responsable) REFERENCES usuarios(id_usuario)
);

-- Tabla para el registro de recetas médicas
CREATE TABLE IF NOT EXISTS recetas_medicas (
    id_receta INT PRIMARY KEY AUTO_INCREMENT,
    id_venta INT UNIQUE, -- Relaciona 1 a 1 con una venta
    nombre_paciente VARCHAR(100),
    nombre_medico VARCHAR(100),
    fecha_emision_receta DATE,
    ruta_archivo_pdf VARCHAR(255) NOT NULL, -- Ruta al archivo PDF o imagen de la receta (¡NO CAMBIA!)
    observaciones TEXT,
    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta)
);

-- Tabla para registrar devoluciones a proveedores
CREATE TABLE IF NOT EXISTS devoluciones_proveedores (
    id_devolucion INT PRIMARY KEY AUTO_INCREMENT,
    id_proveedor INT,
    id_producto INT,
    id_lote INT,
    cantidad INT NOT NULL,
    fecha_devolucion DATETIME DEFAULT CURRENT_TIMESTAMP,
    motivo_devolucion TEXT,
    id_usuario_registro INT, -- Quién registró la devolución (personal de farmacia)
    FOREIGN KEY (id_proveedor) REFERENCES proveedores(id_proveedor),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
    FOREIGN KEY (id_lote) REFERENCES lotes_productos(id_lote),
    FOREIGN KEY (id_usuario_registro) REFERENCES usuarios(id_usuario)
);

-- Tabla para almacenar alertas del sistema (stock bajo, caducidad)
CREATE TABLE IF NOT EXISTS alertas (
    id_alerta INT PRIMARY KEY AUTO_INCREMENT,
    tipo_alerta ENUM('Stock Bajo', 'Caducidad Próxima') NOT NULL,
    id_producto INT,
    id_lote INT, -- Para alertas de caducidad
    mensaje TEXT NOT NULL,
    fecha_generacion DATETIME DEFAULT CURRENT_TIMESTAMP,
    resuelta BOOLEAN DEFAULT FALSE,
    fecha_resolucion DATETIME,
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto),
    FOREIGN KEY (id_lote) REFERENCES lotes_productos(id_lote)
);