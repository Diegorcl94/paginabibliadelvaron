CREATE DATABASE IF NOT EXISTS labiblia_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE labiblia_db;

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Usuario admin inicial:
-- usuario: admin
-- clave: Admin12345
INSERT INTO admins (usuario, password)
VALUES ('admin', '$2y$10$K.PMNdt3utnLl.X6WvJ9.O3c85.YOoNwDBnMhRgmNTzRUVzMgbFDa')
ON DUPLICATE KEY UPDATE usuario = usuario;

CREATE TABLE IF NOT EXISTS perfiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_fantasia VARCHAR(150) NOT NULL,
    edad INT NOT NULL,
    nacionalidad VARCHAR(120),
    genero VARCHAR(80),
    ciudad VARCHAR(120),
    telefono VARCHAR(50),
    correo VARCHAR(150),
    password VARCHAR(255),
    foto_perfil VARCHAR(255),
    documento_identidad VARCHAR(255),
    resena TEXT,
    servicio_ofrecer VARCHAR(100),
    servicios TEXT,
    caracteristicas TEXT,
    tono_piel VARCHAR(100),
    estatura VARCHAR(50),
    peso VARCHAR(50),
    medidas VARCHAR(100),
    horario VARCHAR(150),
    monto VARCHAR(100),
    estado ENUM('pendiente','aprobado','rechazado','publicado','eliminado') DEFAULT 'pendiente',
    destacado TINYINT(1) DEFAULT 0,
    verificado TINYINT(1) DEFAULT 0,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS galeria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    perfil_id INT NOT NULL,
    archivo VARCHAR(255) NOT NULL,
    tipo VARCHAR(30) DEFAULT 'imagen',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (perfil_id) REFERENCES perfiles(id) ON DELETE CASCADE
);
