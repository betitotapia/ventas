-- Base recomendada para habilitar sincronización offline por entidad.
-- Ejecutar primero en una copia/respaldo de la base de datos.

ALTER TABLE clientes
  ADD COLUMN sync_uuid CHAR(36) NULL AFTER id_cliente,
  ADD COLUMN updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL,
  ADD UNIQUE KEY uq_clientes_sync_uuid (sync_uuid);

UPDATE clientes
SET sync_uuid = UUID()
WHERE sync_uuid IS NULL;

ALTER TABLE clientes
  MODIFY sync_uuid CHAR(36) NOT NULL;

-- Repetir el mismo patrón por módulo cuando se incorpore a la API:
-- productos/inve01, facturas, detalle_factura, servicios, materiales_servicio, etc.

ALTER TABLE inve01
  ADD COLUMN sync_uuid CHAR(36) NULL AFTER id_producto,
  ADD COLUMN updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL,
  ADD UNIQUE KEY uq_inve01_sync_uuid (sync_uuid);

UPDATE inve01
SET sync_uuid = UUID()
WHERE sync_uuid IS NULL;

ALTER TABLE inve01
  MODIFY sync_uuid CHAR(36) NOT NULL;

ALTER TABLE facturas
  ADD COLUMN sync_uuid CHAR(36) NULL AFTER id_factura,
  ADD COLUMN updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL,
  ADD UNIQUE KEY uq_facturas_sync_uuid (sync_uuid);

UPDATE facturas
SET sync_uuid = UUID()
WHERE sync_uuid IS NULL;

ALTER TABLE facturas
  MODIFY sync_uuid CHAR(36) NOT NULL;

ALTER TABLE detalle_factura
  ADD COLUMN sync_uuid CHAR(36) NULL AFTER id_detalle,
  ADD COLUMN updated_at DATETIME NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  ADD COLUMN deleted_at DATETIME NULL DEFAULT NULL,
  ADD UNIQUE KEY uq_detalle_factura_sync_uuid (sync_uuid);

UPDATE detalle_factura
SET sync_uuid = UUID()
WHERE sync_uuid IS NULL;

ALTER TABLE detalle_factura
  MODIFY sync_uuid CHAR(36) NOT NULL;
