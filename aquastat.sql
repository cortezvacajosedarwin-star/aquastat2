ALTER TABLE clientes
ADD COLUMN zona_id INTEGER;

ALTER TABLE clientes
ADD CONSTRAINT fk_cliente_zona
FOREIGN KEY (zona_id)
REFERENCES zonas(zona_id);

UPDATE clientes SET zona_id = 1 WHERE cliente_id = 1;
UPDATE clientes SET zona_id = 2 WHERE cliente_id = 2;
UPDATE clientes SET zona_id = 3 WHERE cliente_id = 3;
UPDATE clientes SET zona_id = 2 WHERE cliente_id = 4;
UPDATE clientes SET zona_id = 1 WHERE cliente_id = 5;

ALTER TABLE clientes
ADD CONSTRAINT chk_tipo_cliente
CHECK (tipo IN (
    'Residencial',
    'Comercial',
    'Industrial',
    'Institucional'
));

CREATE TABLE ventas (
    venta_id SERIAL PRIMARY KEY,
    cliente_id INTEGER NOT NULL,
    fecha DATE DEFAULT CURRENT_DATE,
    cantidad_litros INTEGER NOT NULL,
    monto NUMERIC(10,2) NOT NULL,

    CONSTRAINT fk_venta_cliente
    FOREIGN KEY (cliente_id)
    REFERENCES clientes(cliente_id)
);

CREATE TABLE clientes ( cliente_id SERIAL PRIMARY KEY, nombre VARCHAR(100) NOT NULL, tipo VARCHAR(50), consumo_m3 NUMERIC(10,2) ); CREATE TABLE zonas ( zona_id SERIAL PRIMARY KEY, nombre VARCHAR(50) NOT NULL, demanda_porcentaje NUMERIC(5,2) ); CREATE TABLE movimientos ( movimiento_id SERIAL PRIMARY KEY, tipo VARCHAR(10), concepto VARCHAR(100), monto NUMERIC(10,2), fecha DATE DEFAULT CURRENT_DATE ); CREATE TABLE produccion ( produccion_id SERIAL PRIMARY KEY, fecha DATE, litros_producidos INTEGER, litros_distribuidos INTEGER ); INSERT INTO clientes(nombre,tipo,consumo_m3) VALUES ('Hotel Los Almendros','Comercial',1840), ('Industrias Beni S.A.','Industrial',1620), ('Colegio San Andres','Institucional',1210), ('Mercado Central','Comercial',1035), ('Urbanizacion Las Palmas','Residencial',890); INSERT INTO zonas(nombre,demanda_porcentaje) VALUES ('Zona Norte',32), ('Zona Centro',27), ('Zona Sur',21), ('Zona Este',13), ('Zona Rural',7); INSERT INTO produccion(fecha,litros_producidos,litros_distribuidos) VALUES ('2026-07-01',48000,47000), ('2026-07-02',51000,50000), ('2026-07-03',49500,48600), ('2026-07-04',52000,51000), ('2026-07-05',50500,49500); INSERT INTO movimientos(tipo,concepto,monto) VALUES ('in','Facturacion residencial',48200), ('in','Facturacion comercial',36500), ('out','Energia electrica',14200), ('out','Insumos quimicos',9800), ('out','Mantenimiento de red',6100);

INSERT INTO ventas(cliente_id,fecha,cantidad_litros,monto)
VALUES
(1,'2026-07-01',5000,2500),
(2,'2026-07-01',4500,2200),
(3,'2026-07-02',3200,1600),
(4,'2026-07-03',2800,1400),
(5,'2026-07-04',3500,1750),
(1,'2026-07-05',5200,2600),
(2,'2026-07-05',4700,2350);

SELECT *
FROM produccion
ORDER BY fecha;

SELECT
    DATE_TRUNC('week', fecha) AS semana,
    SUM(litros_producidos) AS produccion_total
FROM produccion
GROUP BY semana;

SELECT
    DATE_TRUNC('month', fecha) AS mes,
    SUM(litros_producidos) AS produccion_total
FROM produccion
GROUP BY mes;

SELECT
    nombre,
    consumo_m3
FROM clientes
ORDER BY consumo_m3 DESC;

SELECT
    nombre,
    demanda_porcentaje
FROM zonas
ORDER BY demanda_porcentaje DESC;

SELECT
    SUM(monto) AS ingresos
FROM movimientos
WHERE tipo = 'in';

SELECT
    SUM(monto) AS gastos
FROM movimientos
WHERE tipo = 'out';

SELECT
(
    SELECT COALESCE(SUM(monto),0)
    FROM movimientos
    WHERE tipo='in'
)
-
(
    SELECT COALESCE(SUM(monto),0)
    FROM movimientos
    WHERE tipo='out'
)
AS utilidad_neta;

SELECT
    c.nombre,
    SUM(v.cantidad_litros) AS litros_comprados,
    SUM(v.monto) AS total_pagado
FROM clientes c
JOIN ventas v
ON c.cliente_id = v.cliente_id
GROUP BY c.nombre
ORDER BY litros_comprados DESC;

SELECT
    AVG(monto) AS venta_promedio_diaria
FROM ventas;