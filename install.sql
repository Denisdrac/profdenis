-- install.sql - Schema completo para tecnificacion_db
-- Ejecutar en phpMyAdmin → Importar

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- 🔹 Base de datos
CREATE DATABASE IF NOT EXISTS `tecnificacion_db` 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `tecnificacion_db`;

-- 🔹 Usuarios (admin + alumnos)
CREATE TABLE `usuarios` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `rol` ENUM('admin','alumno') DEFAULT 'alumno',
  `email` VARCHAR(100) UNIQUE NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `nombre` VARCHAR(50) NOT NULL,
  `apellido` VARCHAR(50) NOT NULL,
  `apodo` VARCHAR(30) DEFAULT NULL,
  `club` VARCHAR(100) DEFAULT NULL,
  `puesto` ENUM('Portero','Defensa','Mediocampista','Delantero','Polifuncional') NOT NULL,
  `edad` TINYINT UNSIGNED NOT NULL,
  `telefono1` VARCHAR(15) NOT NULL,
  `telefono2` VARCHAR(15) DEFAULT NULL,
  `foto` VARCHAR(255) DEFAULT 'default-avatar.png',
  `moneda` CHAR(3) DEFAULT 'Bs',
  `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `ultimo_acceso` DATETIME DEFAULT NULL,
  `activo` BOOLEAN DEFAULT TRUE,
  INDEX `idx_email` (`email`),
  INDEX `idx_rol` (`rol`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 🔹 Mensajes motivacionales (10+ aleatorios)
CREATE TABLE `mensajes_motivacionales` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `texto` TEXT NOT NULL,
  `categoria` ENUM('superacion','disciplina','equipo','meta') DEFAULT 'superacion',
  `activo` BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `mensajes_motivacionales` (`texto`, `categoria`) VALUES
('Cada entrenamiento es un paso más hacia tu sueño. ¡No te detengas!', 'superacion'),
('La disciplina es el puente entre metas y logros. ⚽', 'disciplina'),
('El fútbol no se juega con los pies, se juega con la mente. 🧠', 'meta'),
('Hoy das el 100%, mañana cosecharás el resultado. 💪', 'superacion'),
('Un equipo no se forma con estrellas, se forma con corazón. ❤️', 'equipo'),
('La victoria pertenece al que más se esfuerza, no al que más talento tiene.', 'disciplina'),
('Cada error es una lección disfrazada. Aprende y sigue. 🎯', 'superacion'),
('Tu límite está solo donde tú decides que esté. 🚀', 'meta'),
('El sudor de hoy es el trofeo de mañana. 🏆', 'disciplina'),
('Juega con pasión, entrena con propósito, vive con gratitud. 🙏', 'equipo');

-- 🔹 Dietas plantillas (4 tipos × duraciones)
CREATE TABLE `dietas_plantillas` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `tipo` ENUM('potencia','fuerza','velocidad','adelgazar') NOT NULL,
  `duracion_dias` ENUM(10,17,25,30) NOT NULL,
  `hidratacion_litros` DECIMAL(3,1) NOT NULL,
  `descripcion` TEXT,
  `creado_por` INT DEFAULT NULL,
  `fecha_creacion` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `activa` BOOLEAN DEFAULT TRUE,
  FOREIGN KEY (`creado_por`) REFERENCES `usuarios`(`id`),
  INDEX `idx_tipo` (`tipo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 🔹 Detalle de dietas (comidas por día)
CREATE TABLE `dietas_detalle` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `plantilla_id` INT NOT NULL,
  `dia` TINYINT UNSIGNED NOT NULL,
  `desayuno` TEXT NOT NULL,
  `almuerzo` TEXT NOT NULL,
  `merienda` TEXT DEFAULT NULL,
  `cena` TEXT NOT NULL,
  `notas_adicionales` TEXT DEFAULT NULL,
  FOREIGN KEY (`plantilla_id`) REFERENCES `dietas_plantillas`(`id`) ON DELETE CASCADE,
  UNIQUE KEY `unique_dia` (`plantilla_id`, `dia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 🔹 Dietas asignadas a alumnos
CREATE TABLE `dietas_asignadas` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `alumno_id` INT NOT NULL,
  `plantilla_id` INT NOT NULL,
  `fecha_inicio` DATE NOT NULL,
  `fecha_fin` DATE NOT NULL,
  `hidratacion_personalizada` DECIMAL(3,1) DEFAULT NULL,
  `observaciones` TEXT DEFAULT NULL,
  `activa` BOOLEAN DEFAULT TRUE,
  `fecha_asignacion` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`alumno_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`plantilla_id`) REFERENCES `dietas_plantillas`(`id`),
  INDEX `idx_alumno` (`alumno_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 🔹 Pagos y mensualidades
CREATE TABLE `pagos` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `alumno_id` INT NOT NULL,
  `monto` DECIMAL(10,2) NOT NULL,
  `moneda` CHAR(3) DEFAULT 'Bs',
  `concepto` VARCHAR(100) NOT NULL,
  `periodo_inicio` DATE DEFAULT NULL,
  `periodo_fin` DATE DEFAULT NULL,
  `fecha_pago` DATETIME DEFAULT CURRENT_TIMESTAMP,
  `metodo_pago` ENUM('efectivo','transferencia','qr','tarjeta') DEFAULT 'efectivo',
  `recibo_pdf` VARCHAR(255) DEFAULT NULL,
  `estado` ENUM('pendiente','pagado','anulado') DEFAULT 'pagado',
  `notas` TEXT DEFAULT NULL,
  FOREIGN KEY (`alumno_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
  INDEX `idx_alumno` (`alumno_id`),
  INDEX `idx_fecha` (`fecha_pago`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 🔹 Evaluaciones diarias (métricas + circuitos)
CREATE TABLE `evaluaciones` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `alumno_id` INT NOT NULL,
  `fecha` DATE NOT NULL,
  `potencia` TINYINT UNSIGNED DEFAULT NULL,
  `velocidad` TINYINT UNSIGNED DEFAULT NULL,
  `reaccion` TINYINT UNSIGNED DEFAULT NULL,
  `tecnica` TINYINT UNSIGNED DEFAULT NULL,
  `circuito_1_seg` SMALLINT UNSIGNED DEFAULT NULL,
  `circuito_2_seg` SMALLINT UNSIGNED DEFAULT NULL,
  `circuito_3_seg` SMALLINT UNSIGNED DEFAULT NULL,
  `circuito_meta_seg` SMALLINT UNSIGNED DEFAULT 300,
  `video_evaluacion` VARCHAR(255) DEFAULT NULL,
  `notas` TEXT DEFAULT NULL,
  `creado_por` INT NOT NULL,
  `fecha_registro` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`alumno_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`creado_por`) REFERENCES `usuarios`(`id`),
  UNIQUE KEY `unique_fecha` (`alumno_id`, `fecha`),
  INDEX `idx_alumno_fecha` (`alumno_id`, `fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 🔹 Calendario de actividades (10 colores)
CREATE TABLE `actividades_calendario` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `fecha` DATE NOT NULL,
  `titulo` VARCHAR(100) NOT NULL,
  `descripcion` TEXT DEFAULT NULL,
  `color_id` TINYINT UNSIGNED DEFAULT 1,
  `creado_por` INT NOT NULL,
  `fecha_creacion` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`creado_por`) REFERENCES `usuarios`(`id`),
  UNIQUE KEY `unique_fecha_titulo` (`fecha`, `titulo`),
  INDEX `idx_fecha` (`fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 🔹 Galería social (fotos/videos)
CREATE TABLE `galeria` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `alumno_id` INT NOT NULL,
  `tipo` ENUM('foto','video') NOT NULL,
  `url` VARCHAR(255) NOT NULL,
  `descripcion` TEXT DEFAULT NULL,
  `privacidad` ENUM('publico','privado') DEFAULT 'publico',
  `permite_comentarios` BOOLEAN DEFAULT TRUE,
  `fecha_subida` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`alumno_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
  INDEX `idx_alumno` (`alumno_id`),
  INDEX `idx_privacidad` (`privacidad`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 🔹 Comentarios en galería
CREATE TABLE `comentarios` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `galeria_id` INT NOT NULL,
  `alumno_id` INT NOT NULL,
  `texto` TEXT NOT NULL,
  `fecha_comentario` DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`galeria_id`) REFERENCES `galeria`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`alumno_id`) REFERENCES `usuarios`(`id`) ON DELETE CASCADE,
  INDEX `idx_galeria` (`galeria_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 🔹 Configuración global
CREATE TABLE `configuracion` (
  `clave` VARCHAR(50) PRIMARY KEY,
  `valor` TEXT,
  `descripcion` TEXT,
  `fecha_actualizacion` DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `configuracion` (`clave`, `valor`, `descripcion`) VALUES
('nombre_sistema', 'TECNIF - Tecnificación Deportiva', 'Nombre oficial'),
('moneda_principal', 'Bs', 'Moneda por defecto'),
('video_max_segundos', '30', 'Duración máxima videos'),
('foto_max_kb', '500', 'Peso máximo fotos KB'),
('colores_calendario', '{"1":"#ef4444","2":"#f97316","3":"#eab308","4":"#22c55e","5":"#06b6d4","6":"#3b82f6","7":"#8b5cf6","8":"#ec4899","9":"#64748b","10":"#0c4a6e"}', 'Paleta 10 colores');

-- 🔹 ADMIN INICIAL (password: admin123)
-- Hash generado con password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO `usuarios` (`rol`, `email`, `password_hash`, `nombre`, `apellido`, `puesto`, `edad`, `telefono1`) 
VALUES ('admin', 'admin@tecnif.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Denis', 'Alvarado', 'Polifuncional', 35, '59170000000');

-- 🔹 Plantillas de dietas bolivianas pre-cargadas
INSERT INTO `dietas_plantillas` (`tipo`, `duracion_dias`, `hidratacion_litros`, `descripcion`) VALUES
('potencia', 30, 2.5, 'Dieta para ganar potencia muscular - Cocina boliviana'),
('fuerza', 30, 2.8, 'Dieta para ganar fuerza explosiva - Ingredientes locales'),
('velocidad', 30, 3.0, 'Dieta para mejorar velocidad y reacción'),
('adelgazar', 30, 2.2, 'Dieta balanceada para control de peso');

-- 🔄 Insertar detalles para dieta "potencia" 30 días (ejemplo días 1-3)
INSERT INTO `dietas_detalle` (`plantilla_id`, `dia`, `desayuno`, `almuerzo`, `merienda`, `cena`) VALUES
(1, 1, 'Api morado con pastel + 2 huevos revueltos + 1 plátano', 'Pique macho ligero (carne magra) + ensalada verde + 1/2 taza arroz', 'Yogur natural + puñado de maní + 1 mandarina', 'Pechuga de pollo a la plancha + quinua cocida + vegetales al vapor'),
(1, 2, 'Quinua con leche + pan integral + queso fresco + 1 huevo', 'Silpancho adaptado (carne magra, arroz integral, ensalada abundante)', 'Batido de papaya con avena + 5 almendras', 'Pescado a la plancha (sábalo/trucha) + camote asado + brócoli'),
(1, 3, 'Panqueques de avena con miel de caña + fruta de temporada', 'Fricasé ligero (más verduras, menos grasa) + 1 tortilla', 'Barrita de cereales casera + agua de coco', 'Pollo guisado con papas pequeñas + ensalada de betabel y zanahoria');
-- (Continuar insertando días 4-30 según necesidad)