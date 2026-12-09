CREATE DATABASE IF NOT EXISTS usuarios CHARACTER SET utf8mb4;

use usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- le damos permiso a la base de datos "muubus"
grant all on muubus.* to gestor@'localhost';
