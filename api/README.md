# API Ventas

Esta API vive en paralelo al sistema web actual. La primera versión usa la misma base de datos y no cambia el flujo existente de páginas ni archivos `ajax/`.

## Endpoints iniciales

- `GET /ventas/api/v1/health`
- `POST /ventas/api/v1/auth/login`
- `GET /ventas/api/v1/clientes`
- `GET /ventas/api/v1/clientes/{id}`
- `POST /ventas/api/v1/clientes`
- `GET /ventas/api/v1/productos`
- `GET /ventas/api/v1/productos/{id}`
- `GET /ventas/api/v1/remisiones`
- `GET /ventas/api/v1/remisiones/{id}`
- `POST /ventas/api/v1/remisiones`
- `PUT /ventas/api/v1/remisiones/{id}`
- `DELETE /ventas/api/v1/remisiones/{id}`
- `POST /ventas/api/v1/remisiones/{id}/cancelar`
- `POST /ventas/api/v1/remisiones/{id}/partidas`
- `PUT /ventas/api/v1/remisiones/{id}/partidas/{id_detalle}`
- `DELETE /ventas/api/v1/remisiones/{id}/partidas/{id_detalle}`
- `GET /ventas/api/v1/facturas`
- `GET /ventas/api/v1/facturas/{id}`
- `GET /ventas/api/v1/sync`

Si Apache no tiene rewrite activo, usa `index.php?path=...`, por ejemplo:

```text
http://localhost/ventas/api/v1/index.php?path=health
```

## Login

```http
POST /ventas/api/v1/auth/login
Content-Type: application/json

{
  "user_name": "admin",
  "user_password": "admin"
}
```

La respuesta incluye un token `Bearer` para usar en las demás rutas:

```http
Authorization: Bearer TOKEN_AQUI
```

## Sincronización

El endpoint `/sync` está preparado como punto de entrada. Para sincronización real se recomienda agregar columnas de control a las tablas que se vayan exponiendo por API: `sync_uuid`, `updated_at`, `deleted_at` y, cuando aplique, `device_id` o `last_modified_by`.

## Productos

La tabla de productos usada por la API es `inve01`.

```http
GET /ventas/api/v1/productos?q=guante
Authorization: Bearer TOKEN_AQUI
```

Campos principales:

- `id_producto`
- `clave`
- `clave_alterna`
- `descripcion`
- `existencia`

## Remisiones

En la base actual las remisiones viven en la tabla `facturas`. Por claridad, la API permite consultar con cualquiera de las dos rutas:

```http
GET /ventas/api/v1/remisiones
GET /ventas/api/v1/facturas
```

Para ver una remisión con partidas:

```http
GET /ventas/api/v1/remisiones/123
Authorization: Bearer TOKEN_AQUI
```

El detalle se obtiene desde `detalle_factura` y se relaciona con `inve01`.

### Crear remisión

```http
POST /ventas/api/v1/remisiones
Authorization: Bearer TOKEN_AQUI
Content-Type: application/json

{
  "id_cliente": 1,
  "fecha_factura": "2026-06-12",
  "compra": "OC-123",
  "cotizacion": "COT-123",
  "doctor": "Dr. Demo",
  "paciente": "Paciente Demo",
  "material": "Venta",
  "pago": "Crédito",
  "d_factura": "SI",
  "linea_remision": "Coronarios",
  "observaciones": "Creada desde API",
  "partidas": [
    {
      "id_producto": 1,
      "referencia": "REF-001",
      "lote": "L001",
      "caducidad": "2027-12-31",
      "almacen": "Principal",
      "cantidad": 1,
      "precio_venta": 1000
    }
  ]
}
```

La API calcula `numero_factura/numero_remision` por vendedor y recalcula `total_venta` desde las partidas usando el IVA de `perfil`.
Para `POST /remisiones`, `partidas` es obligatorio y debe incluir al menos un producto.

### Editar encabezado

```http
PUT /ventas/api/v1/remisiones/123
Authorization: Bearer TOKEN_AQUI
Content-Type: application/json

{
  "doctor": "Dr. Actualizado",
  "paciente": "Paciente Actualizado",
  "observaciones": "Cambio desde API"
}
```

### Partidas

```http
POST /ventas/api/v1/remisiones/123/partidas
PUT /ventas/api/v1/remisiones/123/partidas/456
DELETE /ventas/api/v1/remisiones/123/partidas/456
```

Cada alta o edición de partida recalcula el total de la remisión.

### Cancelar

```http
POST /ventas/api/v1/remisiones/123/cancelar
```

También se puede usar:

```http
DELETE /ventas/api/v1/remisiones/123
```

La cancelación solo se permite cuando `estado_factura` es `1` (`SIN FACTURAR`).
