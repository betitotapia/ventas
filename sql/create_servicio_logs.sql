-- Tabla para registrar acciones sobre remisiones/servicios
CREATE TABLE IF NOT EXISTS servicio_logs (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_servicio INT NULL,
  numero_servicio VARCHAR(50) NULL,
  accion VARCHAR(50) NOT NULL,
  user_id INT NULL,
  user_name VARCHAR(100) NULL,
  detalles TEXT NULL,
  ip VARCHAR(45) NULL,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_servicio (id_servicio),
  INDEX idx_numero (numero_servicio)
);
