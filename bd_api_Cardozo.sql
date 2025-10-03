
CREATE DATABASE bd_api_comercial;

CREATE TABLE proveedores (
    id_proveedor INT AUTO_INCREMENT NOT NULL,
    nombres VARCHAR(15) NOT NULL,
    ap VARCHAR(10),
    celular VARCHAR(20) NOT NULL,
    fec_insercion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fec_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    estado CHAR(1) NOT NULL,
    PRIMARY KEY(id_proveedor)
) ENGINE=INNODB;

-- Insertar proveedores
INSERT INTO proveedores (nombres, ap, celular, estado)
VALUES 
('Carlos', 'Gomez', '78945612', 'A'),
('Ana', 'Lopez', '74589632', 'A'),
('Jhimi', 'Perez', '71234567', 'A'),
('Fabricio', 'Santos', '72345678', 'A'),
('Miguel', 'Diaz', '73456789', 'A'),
('Emanuel', 'Torres', '74567890', 'A');

-- Crear tabla productos
CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT NOT NULL,
    id_proveedor INT NOT NULL,
    marca VARCHAR(20) NOT NULL,
    talla VARCHAR(20) NOT NULL,
    modelo VARCHAR(20) NOT NULL,
    fec_insercion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    fec_modificacion TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP, 
    estado CHAR(1) NOT NULL,
    PRIMARY KEY(id_producto),
    FOREIGN KEY(id_proveedor) REFERENCES proveedores(id_proveedor)
) ENGINE=INNODB;

-- Insertar productos
INSERT INTO productos (id_proveedor, marca, talla, modelo, estado)
VALUES
(1, 'Nike', '42', 'AirMax', 'A'),
(1, 'Puma', '41', 'Suede', 'A'),
(2, 'Adidas', '40', 'Superstar', 'A'),
(2, 'Reebok', '39', 'Classic', 'A'),
(3, 'Vans', '43', 'OldSkool', 'A'),
(3, 'Converse', '42', 'ChuckTaylor', 'A'),
(4, 'NewBalance', '44', '574', 'A'),
(4, 'Asics', '43', 'GelKayano', 'A'),
(5, 'UnderArmour', '42', 'Curry', 'A'),
(5, 'Fila', '41', 'Disruptor', 'A'),
(6, 'Skechers', '40', 'D\'Lites', 'A'),
(6, 'Jordan', '43', 'Retro', 'A');