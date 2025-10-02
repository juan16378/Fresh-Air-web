-- Base de datos


-- Tabla de usuarios
CREATE TABLE `usuarios` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `nombre` VARCHAR(100) NOT NULL,
  `apellido` VARCHAR(100) NOT NULL,
  `correo` VARCHAR(100) NOT NULL,
  `contrasena` VARCHAR(255) NOT NULL,
  `fecha_registro` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `rol` ENUM('usuario','admin') DEFAULT 'usuario',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ✅ Crear administrador fijo
INSERT INTO `usuarios` (`nombre`, `apellido`, `correo`, `contrasena`, `rol`)
VALUES 
('Admin', 'Principal', 'admin@correo.com', '$2y$10$abcdefghijklmnopqrstuv', 'admin');
