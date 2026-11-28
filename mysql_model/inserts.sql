CREATE DATABASE registro_cobros;
USE registro_cobros;

CREATE TABLE metodo_pago (
	id_metodo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30)
);

CREATE TABLE pagos (
    id_pago INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    id_metodo INT NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta),
    FOREIGN KEY (id_metodo) REFERENCES metodo_pago(id_metodo)
);

CREATE TABLE roles (
	id_rol INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(30)
);

CREATE TABLE area (
	id_area INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(20)
);

INSERT INTO area (nombre) VALUES
    ('Maternal'),
    ('Kinder'),
    ('Primaria');

CREATE TABLE usuarios (
	id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_rol INT NOT NULL,
    id_area INT NOT NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    nombre VARCHAR(30) NOT NULL,
    apellido_pat VARCHAR(30) NOT NULL,
    apellido_mat VARCHAR(30) NOT NULL,
    email VARCHAR(255) NOT NULL,
    telefono VARCHAR(30) NOT NULL,
    psswd VARCHAR(255),
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_rol) REFERENCES roles(id_rol),
    FOREIGN KEY (id_area) REFERENCES area (id_area)
);

-- Falta definir qué es "concepto"
CREATE TABLE concepto (
	id_concepto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    descripcion VARCHAR(100),
    precio DECIMAL(10,2) NOT NULL DEFAULT 0
);

INSERT INTO concepto (nombre) VALUES
    ('Colegiatura'),
    ('Uniforme'),
    ('Curso Extracurricular'),
    ('Lunch');
    
SELECT * from concepto;    

CREATE TABLE ventas (
	id_venta INT AUTO_INCREMENT PRIMARY KEY,
    id_concepto INT NOT NULL,
    id_usuario INT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_concepto) REFERENCES concepto(id_concepto),
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

CREATE TABLE detalle_ventas (
	id_detalle INT AUTO_INCREMENT PRIMARY KEY,
    id_venta INT NOT NULL,
    cantidad INT NOT NULL,
    subtotal DECIMAL(10,2) DEFAULT 0,
    descuento DECIMAL(10,2) DEFAULT 0, 
    total DECIMAL(10,2) DEFAULT 0,
    FOREIGN KEY (id_venta) REFERENCES ventas(id_venta)
);

CREATE TABLE deudas (
    id_deuda INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_concepto INT NOT NULL DEFAULT 2,
    monto DECIMAL(10,2) NOT NULL,
    fecha_generacion DATETIME NOT NULL DEFAULT(current_date()),
    fecha_vencimiento DATE,
    pagado TINYINT(1) NOT NULL DEFAULT 0,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
    FOREIGN KEY (id_concepto) REFERENCES concepto(id_concepto)
);

SELECT
	d.id_deuda,
    concat(u.nombre, ' ', u.apellido_pat, ' ', u.apellido_mat) as nombre,
    d.monto,
    d.pagado
FROM deudas d
JOIN usuarios u WHERE d.id_usuario = u.id_usuario;

INSERT INTO area (nombre) VALUES
    ('Maternal'),
    ('Kinder'),
    ('Primaria');
    
INSERT INTO concepto (nombre) VALUES
    ('Colegiatura'),
    ('Uniforme'),
    ('Curso Extracurricular'),
    ('Lunch');
    
SELECT * FROM concepto;
    
INSERT INTO roles (nombre) VALUES
	('Administrador'),
    ('Alumno');

ALTER TABLE usuarios 
MODIFY COLUMN id_rol INT NOT NULL DEFAULT 2;

SELECT * FROM area;