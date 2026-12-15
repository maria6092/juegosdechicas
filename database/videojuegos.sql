CREATE DATABASE IF NOT EXISTS juegosdechicas
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE juegosdechicas;

CREATE TABLE videojuegos (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE,
  genero VARCHAR(50) NOT NULL,
  descripcion TEXT NOT NULL,
  precio DECIMAL(8,2) NOT NULL,
  max_usuarios INT UNSIGNED NOT NULL,
  tipo ENUM('online','descargable') NOT NULL,
  created_at TIMESTAMP NULL,
  updated_at TIMESTAMP NULL
);

-- Datos de ejemplo (opcional)
INSERT INTO videojuegos
  (nombre, genero, descripcion, precio, max_usuarios, tipo, created_at, updated_at)
VALUES
('Barbie Beauty Boutique', 'Moda y estilo', 'Gestiona tu propio salón de belleza: peina, maquilla y viste a las clientas de Barbie.', 12.99, 1, 'descargable', NOW(), NOW()),
('Barbie and the Three Musketeers', 'Aventura', 'Acompaña a Corinne y a sus amigas mosqueteras en una aventura de espadas, acrobacias y amistad.', 9.99, 1, 'descargable', NOW(), NOW()),
('Monster High: La Chica Nueva del Insti', 'Aventura', 'Ayuda a Frankie Stein en su primer día en el instituto Monster High: conoce a sus compañeras y supera los retos del cole.', 19.95, 1, 'descargable', NOW(), NOW()),
('Monster High: El Patinaje Laberíntico', 'Deportes', 'Patina a toda velocidad con las alumnas de Monster High por laberintos llenos de obstáculos.', 14.95, 1, 'descargable', NOW(), NOW()),
('Disney Princesas: Un Viaje Encantado', 'Aventura', 'Acompaña a las princesas Disney en un viaje por sus mundos mágicos, con misiones y minijuegos.', 9.99, 1, 'descargable', NOW(), NOW()),
('Style Boutique', 'Moda y estilo', 'Dirige tu propia boutique: asesora a las clientas, combina looks y sigue las últimas tendencias.', 24.99, 1, 'descargable', NOW(), NOW()),
('Animal Crossing: New Leaf', 'Simulación', 'Conviértete en alcaldesa de tu pueblo: decora, haz amigos y visita los pueblos de otros jugadores.', 39.99, 4, 'online', NOW(), NOW()),
('Animal Crossing: Happy Home Designer', 'Simulación', 'Diseña casas y espacios a medida para los vecinos de Animal Crossing como arquitecta de interiores.', 34.99, 1, 'descargable', NOW(), NOW()),
('Nintendogs (Nintendo DS)', 'Simulación', 'Adopta, cuida y entrena a tu cachorro virtual en Nintendo DS, y sal a pasear con él.', 29.99, 1, 'descargable', NOW(), NOW());
