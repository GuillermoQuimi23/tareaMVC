CREATE DATABASE IF NOT EXISTS tareaMVC;
USE tareaMVC;

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO productos (nombre, descripcion, precio, stock) VALUES
('Laptop', 'Laptop HP 15 pulgadas', 1200.50, 10),
('Mouse', 'Mouse inalámbrico Logitech', 25.99, 50),
('Teclado', 'Teclado mecánico RGB', 60.00, 30),
('Monitor', 'Monitor 24 pulgadas FullHD', 150.00, 15),
('Auriculares', 'Auriculares Bluetooth Sony', 80.75, 20);
