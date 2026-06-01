CREATE DATABASE IF NOT EXISTS evaluacion_estudiantes
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE evaluacion_estudiantes;

CREATE TABLE IF NOT EXISTS estudiantes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    edad INT NOT NULL,
    curso VARCHAR(20) NOT NULL,
    fecha_registro DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO estudiantes (nombre, edad, curso) VALUES
('Camila Rojas', 16, '2° Medio'),
('Martín Pérez', 17, '3° Medio');
