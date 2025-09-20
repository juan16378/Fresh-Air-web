-- =========================
-- TABLA PRODUCTO
-- =========================
CREATE TABLE producto (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar los productos iniciales
INSERT INTO producto (nombre, descripcion, precio, stock) VALUES
('Ventilador Inteligente', 'Controla la frescura de tu espacio desde cualquier lugar con solo un clic.', 140000, 10),
('Programa Inteligente', 'Un programa diseñado para brindarte control total y comodidad, gestionando tu sistema de ventilación desde una sola web.', 70000, 20);

-- =========================
-- TABLA CARRITO
-- =========================
CREATE TABLE carrito (
    id_carrito INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_producto INT NOT NULL,
    cantidad INT DEFAULT 1,
    fecha_agregado TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id),
    FOREIGN KEY (id_producto) REFERENCES producto(id_producto)
);
