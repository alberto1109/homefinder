CREATE DATABASE IF NOT EXISTS homefinder_db;
USE homefinder_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS inmuebles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    precio DECIMAL(15, 2) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    metros_cuadrados INT NOT NULL,
    imagen VARCHAR(255) DEFAULT NULL,
    tipo_inmueble ENUM('piso', 'casa') NOT NULL,
    usuario_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS pisos (
    inmueble_id INT PRIMARY KEY,
    planta INT NOT NULL,
    tiene_ascensor BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (inmueble_id) REFERENCES inmuebles(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS casas (
    inmueble_id INT PRIMARY KEY,
    metros_jardin INT DEFAULT 0,
    tiene_piscina BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (inmueble_id) REFERENCES inmuebles(id) ON DELETE CASCADE
);

INSERT INTO usuarios (nombre, email, password) VALUES
('Admin', 'admin@homefinder.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); 

INSERT INTO inmuebles (titulo, precio, direccion, metros_cuadrados, tipo_inmueble, usuario_id) VALUES
('Ático luminoso en el centro', 250000.00, 'Calle Mayor 1, Madrid', 85, 'piso', 1),
('Villa con piscina y vistas', 450000.00, 'Avenida del Mar 15, Valencia', 150, 'casa', 1);

INSERT INTO pisos (inmueble_id, planta, tiene_ascensor) VALUES (1, 5, 1);
INSERT INTO casas (inmueble_id, metros_jardin, tiene_piscina) VALUES (2, 200, 1);