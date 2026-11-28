SELECT * FROM deudas;

SHOW CREATE TABLE deudas;

ALTER TABLE deudas 
ADD COLUMN id_venta INT DEFAULT NULL,
ADD CONSTRAINT deudas_ibfk_4 FOREIGN KEY (id_venta) REFERENCES ventas(id_venta);

ALTER TABLE deudas
ADD CONSTRAINT uq_id_venta UNIQUE (id_venta);

SELECT
    lunch.*,
    d.metodo_pago as metodo,
    m.nombre,
    d.pagado,
    CONCAT(u.nombre, ' ', u.apellido_pat, ' ', u.apellido_mat) AS nombre,
    a.nombre AS area,
    u.id_area,
    v.fecha
FROM detalle_lunch AS lunch
JOIN detalle_ventas d ON lunch.id_detalle = d.id_detalle
JOIN metodo_pago m ON d.metodo_pago = m.id_metodo
JOIN ventas v ON d.id_venta = v.id_venta
JOIN usuarios u ON v.id_usuario = u.id_usuario
JOIN area a ON u.id_area = a.id_area
WHERE u.id_area = 1;

SHOW CREATE TABLE detalle_lunch;
SHOW CREATE TABLE ventas;
SHOW CREATE TABLE deudas;
SHOW CREATE TABLE detalle_ventas;
SELECT MONTH(fecha_vencimiento) as mes FROM deudas WHERE id_usuario = 1 AND dias_atraso > 0 AND id_concepto = 2;

SELECT * FROM concepto;

SELECT 
                MONTH(fecha_vencimiento) as mes 
              FROM deudas 
              WHERE 
                   id_usuario = 1
                   AND dias_atraso > 0
                   AND pagado = 0 
                   AND id_concepto = 2;

SELECT * FROM detalle_ventas;

SELECT SUM(monto - monto_original) AS total FROM deudas WHERE id_usuario = 1 AND pagado = 0 AND  id_concepto = 2;

ALTER TABLE `detalle_uniformes`
  MODIFY `cantidad_short_falda` INT DEFAULT 0,
  MODIFY `cantidad_playera` INT DEFAULT 0,
  MODIFY `cantidad_gala` INT DEFAULT 0,
  MODIFY `cantidad_short` INT DEFAULT 0,
  MODIFY `talla_short` INT DEFAULT 0,
  MODIFY `talla_playera` INT DEFAULT 0,
  MODIFY `talla_short_falda` INT DEFAULT 0,
  MODIFY `talla_gala` INT DEFAULT 0;

UPDATE `detalle_uniformes`
SET
  cantidad_short_falda = IFNULL(cantidad_short_falda, 0),
  cantidad_playera = IFNULL(cantidad_playera, 0),
  cantidad_gala = IFNULL(cantidad_gala, 0),
  cantidad_short = IFNULL(cantidad_short, 0),
  talla_short = IFNULL(talla_short, 0),
  talla_playera = IFNULL(talla_playera, 0),
  talla_short_falda = IFNULL(talla_short_falda, 0),
  talla_gala = IFNULL(talla_gala, 0);

SELECT
    v.id_venta,
    d.id_detalle,
    CONCAT(u.nombre, ' ', u.apellido_pat, ' ', u.apellido_mat) as nombre,
    v.id_usuario,
    a.nombre as area,
    a.id_area,
    c.nombre as concepto,
    c.id_concepto as id_concepto,
    d.cantidad,
    d.subtotal, 
    d.descuento,
    d.abono,
    (d.total - d.abono) as deuda,
    m.id_metodo as id_metodo,
    m.nombre as metodo_pago,
    d.total,
    v.fecha
FROM detalle_ventas AS d
JOIN ventas v ON d.id_venta = v.id_venta
JOIN usuarios u ON v.id_usuario = u.id_usuario
JOIN concepto c ON v.id_concepto = c.id_concepto
JOIN metodo_pago m ON d.metodo_pago = m.id_metodo
JOIN area a ON u.id_area = a.id_area
WHERE 1 AND c.id_concepto = 3;

SELECT
    lunch.*,
    d.metodo_pago as metodo,
    m.nombre,
    d.pagado,
    CONCAT(u.nombre, ' ', u.apellido_pat, ' ', u.apellido_mat) AS nombre,
    a.nombre AS area,
    u.id_area,
    v.fecha
FROM detalle_lunch AS lunch
JOIN detalle_ventas d ON lunch.id_detalle = d.id_detalle
JOIN metodo_pago m ON d.metodo_pago = m.id_metodo
JOIN ventas v ON d.id_venta = v.id_venta
JOIN usuarios u ON v.id_usuario = u.id_usuario
JOIN area a ON u.id_area = a.id_area
WHERE d.metodo_pago = 2