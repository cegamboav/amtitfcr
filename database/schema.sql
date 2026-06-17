CREATE DATABASE IF NOT EXISTS TodoSportWeb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE TodoSportWeb;

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type ENUM('evento','noticia') NOT NULL DEFAULT 'evento',
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    excerpt TEXT,
    content LONGTEXT,
    image VARCHAR(255),
    event_date DATE,
    registration_link VARCHAR(500),
    allow_registration TINYINT(1) NOT NULL DEFAULT 0,
    category_id INT NULL,
    active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY slug (slug)
);

CREATE TABLE IF NOT EXISTS carousel (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255),
    description TEXT,
    image VARCHAR(255),
    button_text VARCHAR(100),
    link VARCHAR(500),
    duration INT DEFAULT 5000,
    position INT DEFAULT 0,
    active TINYINT(1) NOT NULL DEFAULT 1
);

CREATE TABLE IF NOT EXISTS academias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    instructor VARCHAR(255),
    provincia VARCHAR(100),
    direccion VARCHAR(255),
    telefono VARCHAR(50),
    descripcion TEXT,
    foto VARCHAR(255),
    activo TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS escuelas_web (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    direccion VARCHAR(255),
    telefono VARCHAR(50),
    nombre_profesor VARCHAR(255),
    email_profesor VARCHAR(255),
    telefono_profesor VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS grados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_grado VARCHAR(10) NOT NULL,
    nombre_grado VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS inscripciones_eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    post_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    escuela_id INT,
    codigo_grado VARCHAR(10),
    fecha_nacimiento DATE,
    sexo TINYINT,
    peso DECIMAL(5,2),
    estatura INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);

INSERT INTO categories (name) VALUES ('General');

INSERT INTO grados (codigo_grado, nombre_grado) VALUES
('10', '10 Gup - Blanco'),
('9', '9 Gup - Blanco punta amarillo'),
('8', '8 Gup - Amarillo'),
('7', '7 Gup - Amarillo punta verde'),
('6', '6 Gup - Verde'),
('5', '5 Gup - Verde punta azul'),
('4', '4 Gup - Azul'),
('3', '3 Gup - Azul punta rojo'),
('2', '2 Gup - Rojo'),
('1', '1 Gup - Rojo punta negro'),
('1D', '1 Dan - Negro');

INSERT INTO escuelas_web (nombre, direccion, telefono, nombre_profesor, email_profesor, telefono_profesor) VALUES
('Academia Demo ITF', 'San José', '8888-8888', 'Prof. Demo', 'demo@amtcr.com', '8888-8888');

INSERT INTO posts (type, title, slug, excerpt, content, event_date, allow_registration, active, category_id) VALUES
('evento', 'Campeonato Nacional Demo 2026', 'campeonato-nacional-demo-2026',
 'Evento de prueba local', 'Contenido del evento de prueba para desarrollo local.',
 '2026-12-15', 1, 1, 1);

INSERT INTO inscripciones_eventos (post_id, nombre, apellido, escuela_id, codigo_grado, fecha_nacimiento, sexo, peso, estatura) VALUES
(1, 'Juan', 'Pérez', 1, '6', '2010-05-15', 1, 45.5, 150);
