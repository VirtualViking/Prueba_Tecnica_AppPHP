-- Parte 2: Consultas SQL
-- MySQL

-- 1. Total facturado por cliente durante 2026, de mayor a menor.
--    Se agrupa también por id porque dos clientes pueden tener el mismo nombre.
SELECT
    c.nombre,
    SUM(f.total) AS total_facturado
FROM clientes c
INNER JOIN facturas f ON f.cliente_id = c.id
WHERE f.fecha >= '2026-01-01'
  AND f.fecha < '2027-01-01'
GROUP BY c.id, c.nombre
ORDER BY total_facturado DESC;


-- 2. Clientes que nunca han tenido una factura.
--    El LEFT JOIN conserva a todos los clientes; los que no tienen factura quedan con f.id en NULL.
SELECT
    c.id,
    c.nombre,
    c.nit
FROM clientes c
LEFT JOIN facturas f ON f.cliente_id = c.id
WHERE f.id IS NULL;


-- 3. Facturas con saldo pendiente, incluidas las que no tienen ningún pago.
--    COALESCE convierte en 0 la suma de las facturas sin pagos, que de otro modo sería NULL.
SELECT
    f.numero,
    c.nombre AS cliente,
    f.total,
    COALESCE(SUM(p.monto), 0) AS valor_pagado,
    f.total - COALESCE(SUM(p.monto), 0) AS saldo
FROM facturas f
INNER JOIN clientes c ON c.id = f.cliente_id
LEFT JOIN pagos p ON p.factura_id = f.id
GROUP BY f.id, f.numero, c.nombre, f.total
HAVING f.total - COALESCE(SUM(p.monto), 0) > 0;


-- 4. NIT que aparecen más de una vez y cuántas veces aparece cada uno.
SELECT
    nit,
    COUNT(*) AS cantidad
FROM clientes
GROUP BY nit
HAVING COUNT(*) > 1;
