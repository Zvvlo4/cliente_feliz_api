CREATE DATABASE IF NOT EXISTS cliente_feliz;
USE cliente_feliz;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('reclutador', 'candidato') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de ofertas laborales
CREATE TABLE ofertas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descripcion TEXT NOT NULL,
    ubicacion VARCHAR(100),
    activa BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);

-- Tabla de postulaciones
CREATE TABLE postulaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    candidato_id INT NOT NULL,
    oferta_id INT NOT NULL,
    estado ENUM(
        'Postulando',
        'Revisando',
        'Entrevista Psicológica',
        'Entrevista Personal',
        'Seleccionado',
        'Descartado'
    ) DEFAULT 'Postulando',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (candidato_id)
        REFERENCES usuarios(id),

    FOREIGN KEY (oferta_id)
        REFERENCES ofertas(id),

    UNIQUE (candidato_id, oferta_id)
);

-- Historial de cambios de estado y comentarios
CREATE TABLE historial_estados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    postulacion_id INT NOT NULL,
    estado VARCHAR(50) NOT NULL,
    comentario TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (postulacion_id)
        REFERENCES postulaciones(id)
        ON DELETE CASCADE
);

-- Datos iniciales para realizar pruebas
INSERT INTO usuarios (nombre, email, password, rol)
VALUES
('Ana Reclutadora', 'ana@clientefeliz.cl', '123456', 'reclutador'),
('Pedro Candidato', 'pedro@email.cl', '123456', 'candidato');

INSERT INTO ofertas (titulo, descripcion, ubicacion)
VALUES
('Ejecutivo de Atención al Cliente',
 'Atención telefónica y soporte a clientes.',
 'Santiago'),

('Supervisor de Contact Center',
 'Supervisión de equipo de atención al cliente.',
 'Santiago');