<?php

require_once __DIR__ . '/../core/Response.php';
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Request.php';
require_once __DIR__ . '/../core/Auth.php';

$method = $_SERVER['REQUEST_METHOD'];
$path = isset($_GET['path']) ? trim($_GET['path'], '/') : '';

if ($path === '') {
    $scriptName = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    $requestPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = trim(substr($requestPath, strlen($scriptName)), '/');
}

$segments = $path === '' ? array() : explode('/', $path);
$resource = isset($segments[0]) ? $segments[0] : 'health';
$id = isset($segments[1]) ? $segments[1] : null;

$db = ApiDatabase::connection();

if ($resource === 'health' && $method === 'GET') {
    ApiResponse::success(array(
        'service' => 'ventas-api',
        'version' => 'v1',
        'time' => date('c')
    ));
}

if ($resource === 'auth' && $id === 'login' && $method === 'POST') {
    $body = ApiRequest::json();

    if (empty($body['user_name']) || empty($body['user_password'])) {
        ApiResponse::error('user_name y user_password son requeridos.', 422);
    }

    ApiResponse::success(ApiAuth::login($db, $body['user_name'], $body['user_password']));
}

if ($resource === 'clientes') {
    ApiAuth::requireUser();

    if ($method === 'GET') {
        if ($id) {
            getCliente($db, $id);
        }

        listClientes($db);
    }

    if ($method === 'POST') {
        createCliente($db, ApiRequest::json());
    }
}

if ($resource === 'productos') {
    ApiAuth::requireUser();

    if ($method === 'GET') {
        if ($id) {
            getProducto($db, $id);
        }

        listProductos($db);
    }
}

if ($resource === 'facturas' || $resource === 'remisiones') {
    $user = ApiAuth::requireUser();

    if ($method === 'GET') {
        if ($id) {
            getRemision($db, $id);
        }

        listRemisiones($db, $user);
    }

    if ($method === 'POST' && !$id) {
        createRemision($db, $user, ApiRequest::json());
    }

    if ($id && isset($segments[2]) && $segments[2] === 'cancelar' && $method === 'POST') {
        cancelRemision($db, $id);
    }

    if ($id && isset($segments[2]) && $segments[2] === 'partidas') {
        $partidaId = isset($segments[3]) ? $segments[3] : null;

        if ($method === 'POST' && !$partidaId) {
            createRemisionPartida($db, $id, ApiRequest::json());
        }

        if ($method === 'PUT' && $partidaId) {
            updateRemisionPartida($db, $id, $partidaId, ApiRequest::json());
        }

        if ($method === 'DELETE' && $partidaId) {
            deleteRemisionPartida($db, $id, $partidaId);
        }
    }

    if ($method === 'PUT' && $id) {
        updateRemision($db, $id, ApiRequest::json());
    }

    if ($method === 'DELETE' && $id) {
        cancelRemision($db, $id);
    }
}

if ($resource === 'sync' && $method === 'GET') {
    ApiAuth::requireUser();
    ApiResponse::success(array(
        'server_time' => date('c'),
        'status' => 'ready',
        'message' => 'Base de sincronización lista; falta agregar columnas de control por entidad.'
    ));
}

ApiResponse::error('Ruta no encontrada.', 404);

function listClientes($db)
{
    $search = isset($_GET['q']) ? '%' . trim($_GET['q']) . '%' : '%%';
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;
    $limit = max(1, min($limit, 200));

    $stmt = $db->prepare('SELECT id_cliente, clave, nombre_cliente, rfc, calle, numint, numext, colonia, telefono, emailpred FROM clientes WHERE nombre_cliente LIKE ? OR rfc LIKE ? ORDER BY nombre_cliente ASC LIMIT ?');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la consulta de clientes.', 500);
    }

    $stmt->bind_param('ssi', $search, $search, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $clientes = array();

    while ($row = $result->fetch_assoc()) {
        $clientes[] = $row;
    }

    $stmt->close();
    ApiResponse::success($clientes);
}

function getCliente($db, $id)
{
    $id = intval($id);
    $stmt = $db->prepare('SELECT id_cliente, clave, nombre_cliente, rfc, calle, numint, numext, colonia, telefono, emailpred FROM clientes WHERE id_cliente = ? LIMIT 1');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la consulta del cliente.', 500);
    }

    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $cliente = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if (!$cliente) {
        ApiResponse::error('Cliente no encontrado.', 404);
    }

    ApiResponse::success($cliente);
}

function createCliente($db, $body)
{
    if (empty($body['nombre_cliente']) && empty($body['nombre'])) {
        ApiResponse::error('nombre_cliente es requerido.', 422);
    }

    $nombre = isset($body['nombre_cliente']) ? $body['nombre_cliente'] : $body['nombre'];
    $clave = isset($body['clave']) && trim($body['clave']) !== '' ? $body['clave'] : 'A001';
    $rfc = isset($body['rfc']) ? $body['rfc'] : '';
    $calle = isset($body['calle']) ? $body['calle'] : '';
    $numint = isset($body['numint']) ? $body['numint'] : '';
    $numext = isset($body['numext']) ? $body['numext'] : '';
    $colonia = isset($body['colonia']) ? $body['colonia'] : '';
    $telefono = isset($body['telefono']) ? $body['telefono'] : '';
    $email = isset($body['emailpred']) ? $body['emailpred'] : '';

    $stmt = $db->prepare('INSERT INTO clientes (clave, nombre_cliente, rfc, calle, numint, numext, colonia, telefono, emailpred) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar el alta del cliente.', 500);
    }

    $stmt->bind_param('sssssssss', $clave, $nombre, $rfc, $calle, $numint, $numext, $colonia, $telefono, $email);

    if (!$stmt->execute()) {
        ApiResponse::error('No se pudo crear el cliente.', 500, array('db_error' => $stmt->error));
    }

    $newId = $stmt->insert_id;
    $stmt->close();

    getCliente($db, $newId);
}

function listProductos($db)
{
    $search = isset($_GET['q']) ? '%' . trim($_GET['q']) . '%' : '%%';
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;
    $limit = max(1, min($limit, 200));

    $stmt = $db->prepare('SELECT id_producto, clave, clave_alterna, descripcion, existencia FROM inve01 WHERE clave LIKE ? OR clave_alterna LIKE ? OR descripcion LIKE ? ORDER BY clave ASC LIMIT ?');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la consulta de productos.', 500);
    }

    $stmt->bind_param('sssi', $search, $search, $search, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $productos = array();

    while ($row = $result->fetch_assoc()) {
        $productos[] = normalizeProducto($row);
    }

    $stmt->close();
    ApiResponse::success($productos);
}

function getProducto($db, $id)
{
    $id = intval($id);
    $stmt = $db->prepare('SELECT id_producto, clave, clave_alterna, descripcion, existencia FROM inve01 WHERE id_producto = ? LIMIT 1');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la consulta del producto.', 500);
    }

    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $producto = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if (!$producto) {
        ApiResponse::error('Producto no encontrado.', 404);
    }

    ApiResponse::success(normalizeProducto($producto));
}

function listRemisiones($db, $user)
{
    $columns = tableColumns($db, 'facturas');
    $userColumns = tableColumns($db, 'users');
    $limit = isset($_GET['limit']) ? intval($_GET['limit']) : 50;
    $limit = max(1, min($limit, 200));
    $search = isset($_GET['q']) ? trim($_GET['q']) : '';

    $select = remisionSelect($columns, $userColumns);
    $where = array('1 = 1');
    $types = '';
    $params = array();

    if (in_array('status_fact', $columns)) {
        $where[] = 'f.status_fact = 1';
    }

    if ($search !== '') {
        $where[] = '(CAST(f.numero_factura AS CHAR) LIKE ? OR c.nombre_cliente LIKE ?)';
        $like = '%' . $search . '%';
        $types .= 'ss';
        $params[] = $like;
        $params[] = $like;
    }

    $sql = "SELECT $select FROM facturas f INNER JOIN clientes c ON c.id_cliente = f.id_cliente INNER JOIN users u ON u.user_id = f.id_vendedor WHERE " . implode(' AND ', $where) . ' ORDER BY f.id_factura DESC LIMIT ?';
    $types .= 'i';
    $params[] = $limit;

    $stmt = $db->prepare($sql);
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la consulta de remisiones.', 500, array('db_error' => $db->error));
    }

    bindParams($stmt, $types, $params);
    $stmt->execute();
    $result = $stmt->get_result();
    $remisiones = array();

    while ($row = $result->fetch_assoc()) {
        $remisiones[] = normalizeRemision($row);
    }

    $stmt->close();
    ApiResponse::success($remisiones);
}

function getRemision($db, $id)
{
    $columns = tableColumns($db, 'facturas');
    $userColumns = tableColumns($db, 'users');
    $select = remisionSelect($columns, $userColumns);
    $id = intval($id);

    $stmt = $db->prepare("SELECT $select FROM facturas f INNER JOIN clientes c ON c.id_cliente = f.id_cliente INNER JOIN users u ON u.user_id = f.id_vendedor WHERE f.id_factura = ? LIMIT 1");
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la consulta de la remisión.', 500, array('db_error' => $db->error));
    }

    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $remision = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if (!$remision) {
        ApiResponse::error('Remisión no encontrada.', 404);
    }

    $data = normalizeRemision($remision);
    $data['partidas'] = remisionPartidas($db, $remision);

    ApiResponse::success($data);
}

function createRemision($db, $user, $body)
{
    $idCliente = requiredInt($body, 'id_cliente');
    $idVendedor = isset($body['id_vendedor']) ? intval($body['id_vendedor']) : intval($user['user_id']);
    assertExists($db, 'clientes', 'id_cliente', $idCliente, 'Cliente no encontrado.');
    assertExists($db, 'users', 'user_id', $idVendedor, 'Vendedor no encontrado.');

    if (!isset($body['partidas']) || !is_array($body['partidas']) || count($body['partidas']) === 0) {
        ApiResponse::error('partidas es requerido y debe incluir al menos un producto.', 422);
    }

    foreach ($body['partidas'] as $index => $partida) {
        validateRemisionPartidaBody($db, $partida, 'partidas[' . $index . ']');
    }

    $numeroFactura = isset($body['numero_factura']) ? intval($body['numero_factura']) : nextNumeroRemision($db, $idVendedor);
    $fechaFactura = isset($body['fecha_factura']) ? normalizeDate($body['fecha_factura']) : date('Y-m-d');
    $compra = optionalString($body, 'compra');
    $cotizacion = optionalString($body, 'cotizacion');
    $doctor = optionalString($body, 'doctor');
    $paciente = optionalString($body, 'paciente');
    $material = optionalString($body, 'material');
    $pago = optionalString($body, 'pago');
    $dFactura = optionalString($body, 'd_factura');
    $lineaRemision = optionalString($body, 'linea_remision');
    $observaciones = optionalString($body, 'observaciones');
    $estadoFactura = isset($body['estado_factura']) ? intval($body['estado_factura']) : 1;
    $statusFact = isset($body['status_fact']) ? intval($body['status_fact']) : 1;
    $bloqueo = isset($body['bloqueo']) ? intval($body['bloqueo']) : 0;
    $validacion = isset($body['validacion']) ? intval($body['validacion']) : 0;
    $dateCreate = date('Y-m-d H:i:s');
    $totalVenta = 0;

    $stmt = $db->prepare('INSERT INTO facturas (numero_factura, fecha_factura, id_cliente, id_vendedor, total_venta, estado_factura, compra, cotizacion, doctor, paciente, material, pago, d_factura, linea_remision, observaciones, status_fact, bloqueo, validacion, date_create) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar el alta de la remisión.', 500, array('db_error' => $db->error));
    }

    $stmt->bind_param('isiidisssssssssiiis', $numeroFactura, $fechaFactura, $idCliente, $idVendedor, $totalVenta, $estadoFactura, $compra, $cotizacion, $doctor, $paciente, $material, $pago, $dFactura, $lineaRemision, $observaciones, $statusFact, $bloqueo, $validacion, $dateCreate);

    if (!$stmt->execute()) {
        ApiResponse::error('No se pudo crear la remisión.', 500, array('db_error' => $stmt->error));
    }

    $idFactura = $stmt->insert_id;
    $stmt->close();

    if (isset($body['partidas']) && is_array($body['partidas'])) {
        foreach ($body['partidas'] as $partida) {
            insertRemisionPartida($db, $idFactura, $numeroFactura, $idVendedor, $partida);
        }
    }

    recalculateRemisionTotal($db, $idFactura);
    getRemision($db, $idFactura);
}

function updateRemision($db, $id, $body)
{
    $current = findRemisionRow($db, $id);
    if (!$current) {
        ApiResponse::error('Remisión no encontrada.', 404);
    }

    $idCliente = isset($body['id_cliente']) ? intval($body['id_cliente']) : intval($current['id_cliente']);
    $idVendedor = isset($body['id_vendedor']) ? intval($body['id_vendedor']) : intval($current['id_vendedor']);
    assertExists($db, 'clientes', 'id_cliente', $idCliente, 'Cliente no encontrado.');
    assertExists($db, 'users', 'user_id', $idVendedor, 'Vendedor no encontrado.');

    $fechaFactura = isset($body['fecha_factura']) ? normalizeDate($body['fecha_factura']) : $current['fecha_factura'];
    $compra = valueOrCurrent($body, $current, 'compra');
    $cotizacion = valueOrCurrent($body, $current, 'cotizacion');
    $doctor = valueOrCurrent($body, $current, 'doctor');
    $paciente = valueOrCurrent($body, $current, 'paciente');
    $material = valueOrCurrent($body, $current, 'material');
    $pago = valueOrCurrent($body, $current, 'pago');
    $dFactura = valueOrCurrent($body, $current, 'd_factura');
    $lineaRemision = valueOrCurrent($body, $current, 'linea_remision');
    $observaciones = valueOrCurrent($body, $current, 'observaciones');
    $estadoFactura = isset($body['estado_factura']) ? intval($body['estado_factura']) : intval($current['estado_factura']);

    $stmt = $db->prepare('UPDATE facturas SET fecha_factura = ?, id_cliente = ?, id_vendedor = ?, estado_factura = ?, compra = ?, cotizacion = ?, doctor = ?, paciente = ?, material = ?, pago = ?, d_factura = ?, linea_remision = ?, observaciones = ? WHERE id_factura = ?');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la actualización de la remisión.', 500, array('db_error' => $db->error));
    }

    $stmt->bind_param('siiisssssssssi', $fechaFactura, $idCliente, $idVendedor, $estadoFactura, $compra, $cotizacion, $doctor, $paciente, $material, $pago, $dFactura, $lineaRemision, $observaciones, $id);

    if (!$stmt->execute()) {
        ApiResponse::error('No se pudo actualizar la remisión.', 500, array('db_error' => $stmt->error));
    }

    $stmt->close();
    recalculateRemisionTotal($db, $id);
    getRemision($db, $id);
}

function cancelRemision($db, $id)
{
    $current = findRemisionRow($db, $id);
    if (!$current) {
        ApiResponse::error('Remisión no encontrada.', 404);
    }

    if (intval($current['estado_factura']) !== 1) {
        ApiResponse::error('Esta remisión ya está facturada, no se puede cancelar.', 409);
    }

    $statusFact = 0;
    $stmt = $db->prepare('UPDATE facturas SET status_fact = ? WHERE id_factura = ?');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la cancelación de la remisión.', 500);
    }

    $stmt->bind_param('ii', $statusFact, $id);

    if (!$stmt->execute()) {
        ApiResponse::error('No se pudo cancelar la remisión.', 500, array('db_error' => $stmt->error));
    }

    $stmt->close();
    getRemision($db, $id);
}

function createRemisionPartida($db, $idFactura, $body)
{
    $remision = findRemisionRow($db, $idFactura);
    if (!$remision) {
        ApiResponse::error('Remisión no encontrada.', 404);
    }

    insertRemisionPartida($db, $idFactura, intval($remision['numero_factura']), intval($remision['id_vendedor']), $body);
    recalculateRemisionTotal($db, $idFactura);
    getRemision($db, $idFactura);
}

function updateRemisionPartida($db, $idFactura, $idDetalle, $body)
{
    $remision = findRemisionRow($db, $idFactura);
    if (!$remision) {
        ApiResponse::error('Remisión no encontrada.', 404);
    }

    $current = findPartidaRow($db, $idDetalle, intval($remision['numero_factura']), intval($remision['id_vendedor']));
    if (!$current) {
        ApiResponse::error('Partida no encontrada.', 404);
    }

    $idProducto = isset($body['id_producto']) ? intval($body['id_producto']) : intval($current['id_producto']);
    $producto = findProductoRow($db, $idProducto);
    if (!$producto) {
        ApiResponse::error('Producto no encontrado.', 404);
    }

    $sku = isset($body['sku']) ? $body['sku'] : $producto['clave'];
    $referencia = isset($body['referencia']) ? $body['referencia'] : $current['referencia'];
    $lote = isset($body['lote']) ? $body['lote'] : $current['lote'];
    $caducidad = isset($body['caducidad']) ? normalizeDate($body['caducidad']) : $current['caducidad'];
    $almacen = isset($body['almacen']) ? $body['almacen'] : $current['almacen'];
    $cantidad = isset($body['cantidad']) ? intval($body['cantidad']) : intval($current['cantidad']);
    $precioVenta = isset($body['precio_venta']) ? floatval($body['precio_venta']) : floatval($current['precio_venta']);

    if ($cantidad <= 0 || $precioVenta < 0) {
        ApiResponse::error('cantidad debe ser mayor a 0 y precio_venta no puede ser negativo.', 422);
    }

    $stmt = $db->prepare('UPDATE detalle_factura SET id_producto = ?, sku = ?, referencia = ?, lote = ?, caducidad = ?, almacen = ?, cantidad = ?, precio_venta = ? WHERE id_detalle = ?');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la actualización de la partida.', 500, array('db_error' => $db->error));
    }

    $stmt->bind_param('isssssidi', $idProducto, $sku, $referencia, $lote, $caducidad, $almacen, $cantidad, $precioVenta, $idDetalle);

    if (!$stmt->execute()) {
        ApiResponse::error('No se pudo actualizar la partida.', 500, array('db_error' => $stmt->error));
    }

    $stmt->close();
    recalculateRemisionTotal($db, $idFactura);
    getRemision($db, $idFactura);
}

function deleteRemisionPartida($db, $idFactura, $idDetalle)
{
    $remision = findRemisionRow($db, $idFactura);
    if (!$remision) {
        ApiResponse::error('Remisión no encontrada.', 404);
    }

    $current = findPartidaRow($db, $idDetalle, intval($remision['numero_factura']), intval($remision['id_vendedor']));
    if (!$current) {
        ApiResponse::error('Partida no encontrada.', 404);
    }

    $stmt = $db->prepare('DELETE FROM detalle_factura WHERE id_detalle = ?');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la eliminación de la partida.', 500);
    }

    $stmt->bind_param('i', $idDetalle);

    if (!$stmt->execute()) {
        ApiResponse::error('No se pudo eliminar la partida.', 500, array('db_error' => $stmt->error));
    }

    $stmt->close();
    recalculateRemisionTotal($db, $idFactura);
    getRemision($db, $idFactura);
}

function remisionPartidas($db, $remision)
{
    $detalleColumns = tableColumns($db, 'detalle_factura');
    $numeroFactura = intval($remision['numero_factura']);
    $idVendedor = intval($remision['id_vendedor']);
    $where = 'd.numero_factura = ?';
    $types = 'i';
    $params = array($numeroFactura);

    if (in_array('id_vendedor', $detalleColumns)) {
        $where .= ' AND d.id_vendedor = ?';
        $types .= 'i';
        $params[] = $idVendedor;
    }

    $select = array(
        'd.id_detalle',
        'd.numero_factura',
        'd.id_producto',
        'd.cantidad',
        selectColumn($detalleColumns, 'd', 'precio_venta', 'precio_venta', '0'),
        selectColumn($detalleColumns, 'd', 'lote', 'lote', "''"),
        selectColumn($detalleColumns, 'd', 'caducidad', 'caducidad', 'NULL'),
        selectColumn($detalleColumns, 'd', 'referencia', 'referencia', "''"),
        selectColumn($detalleColumns, 'd', 'almacen', 'almacen', "''"),
        'p.clave',
        'p.clave_alterna',
        'p.descripcion'
    );

    $sql = 'SELECT ' . implode(', ', $select) . ' FROM detalle_factura d LEFT JOIN inve01 p ON p.id_producto = d.id_producto WHERE ' . $where . ' ORDER BY d.id_detalle ASC';
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la consulta de partidas.', 500, array('db_error' => $db->error));
    }

    bindParams($stmt, $types, $params);
    $stmt->execute();
    $result = $stmt->get_result();
    $partidas = array();

    while ($row = $result->fetch_assoc()) {
        $cantidad = isset($row['cantidad']) ? floatval($row['cantidad']) : 0;
        $precio = isset($row['precio_venta']) ? floatval($row['precio_venta']) : 0;
        $row['cantidad'] = $cantidad;
        $row['precio_venta'] = $precio;
        $row['total'] = $cantidad * $precio;
        $partidas[] = $row;
    }

    $stmt->close();
    return $partidas;
}

function insertRemisionPartida($db, $idFactura, $numeroFactura, $idVendedor, $body)
{
    validateRemisionPartidaBody($db, $body, 'partida');

    $idProducto = requiredInt($body, 'id_producto');
    $producto = findProductoRow($db, $idProducto);
    $cantidad = requiredInt($body, 'cantidad');
    $precioVenta = requiredFloat($body, 'precio_venta');

    $sku = isset($body['sku']) ? $body['sku'] : $producto['clave'];
    $referencia = isset($body['referencia']) ? $body['referencia'] : $producto['clave_alterna'];
    $lote = optionalString($body, 'lote');
    $caducidad = isset($body['caducidad']) && trim($body['caducidad']) !== '' ? normalizeDate($body['caducidad']) : '0000-00-00';
    $almacen = optionalString($body, 'almacen');

    $stmt = $db->prepare('INSERT INTO detalle_factura (numero_factura, id_producto, sku, referencia, lote, caducidad, almacen, cantidad, precio_venta, id_vendedor) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar el alta de la partida.', 500, array('db_error' => $db->error));
    }

    $stmt->bind_param('iisssssidi', $numeroFactura, $idProducto, $sku, $referencia, $lote, $caducidad, $almacen, $cantidad, $precioVenta, $idVendedor);

    if (!$stmt->execute()) {
        ApiResponse::error('No se pudo crear la partida.', 500, array('db_error' => $stmt->error));
    }

    $stmt->close();
}

function validateRemisionPartidaBody($db, $body, $prefix)
{
    if (!is_array($body)) {
        ApiResponse::error($prefix . ' debe ser un objeto JSON.', 422);
    }

    $idProducto = requiredInt($body, 'id_producto');
    if (!findProductoRow($db, $idProducto)) {
        ApiResponse::error($prefix . '.id_producto no existe.', 404);
    }

    $cantidad = requiredInt($body, 'cantidad');
    $precioVenta = requiredFloat($body, 'precio_venta');

    if ($cantidad <= 0) {
        ApiResponse::error($prefix . '.cantidad debe ser mayor a 0.', 422);
    }

    if ($precioVenta < 0) {
        ApiResponse::error($prefix . '.precio_venta no puede ser negativo.', 422);
    }

    if (isset($body['caducidad']) && trim($body['caducidad']) !== '') {
        normalizeDate($body['caducidad']);
    }
}

function recalculateRemisionTotal($db, $idFactura)
{
    $remision = findRemisionRow($db, $idFactura);
    if (!$remision) {
        ApiResponse::error('Remisión no encontrada.', 404);
    }

    $numeroFactura = intval($remision['numero_factura']);
    $idVendedor = intval($remision['id_vendedor']);
    $stmt = $db->prepare('SELECT COALESCE(SUM(cantidad * precio_venta), 0) AS subtotal FROM detalle_factura WHERE numero_factura = ? AND id_vendedor = ?');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar el cálculo de total.', 500);
    }

    $stmt->bind_param('ii', $numeroFactura, $idVendedor);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : array('subtotal' => 0);
    $stmt->close();

    $subtotal = floatval($row['subtotal']);
    $impuesto = getPerfilImpuesto($db);
    $total = $subtotal + (($subtotal * $impuesto) / 100);

    $stmt = $db->prepare('UPDATE facturas SET total_venta = ? WHERE id_factura = ?');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la actualización del total.', 500);
    }

    $totalString = number_format($total, 2, '.', '');
    $stmt->bind_param('si', $totalString, $idFactura);

    if (!$stmt->execute()) {
        ApiResponse::error('No se pudo actualizar el total de la remisión.', 500, array('db_error' => $stmt->error));
    }

    $stmt->close();
}

function nextNumeroRemision($db, $idVendedor)
{
    $stmt = $db->prepare('SELECT COALESCE(MAX(numero_factura), 0) + 1 AS siguiente FROM facturas WHERE id_vendedor = ?');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar el cálculo de folio.', 500);
    }

    $stmt->bind_param('i', $idVendedor);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : array('siguiente' => 1);
    $stmt->close();

    return intval($row['siguiente']);
}

function findRemisionRow($db, $idFactura)
{
    $stmt = $db->prepare('SELECT * FROM facturas WHERE id_factura = ? LIMIT 1');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la búsqueda de remisión.', 500);
    }

    $stmt->bind_param('i', $idFactura);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    return $row;
}

function findPartidaRow($db, $idDetalle, $numeroFactura, $idVendedor)
{
    $stmt = $db->prepare('SELECT * FROM detalle_factura WHERE id_detalle = ? AND numero_factura = ? AND id_vendedor = ? LIMIT 1');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la búsqueda de partida.', 500);
    }

    $stmt->bind_param('iii', $idDetalle, $numeroFactura, $idVendedor);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    return $row;
}

function findProductoRow($db, $idProducto)
{
    $stmt = $db->prepare('SELECT id_producto, clave, clave_alterna, descripcion, existencia FROM inve01 WHERE id_producto = ? LIMIT 1');
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la búsqueda de producto.', 500);
    }

    $stmt->bind_param('i', $idProducto);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    return $row;
}

function assertExists($db, $table, $column, $id, $message)
{
    $safeTable = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    $safeColumn = preg_replace('/[^a-zA-Z0-9_]/', '', $column);
    $stmt = $db->prepare("SELECT 1 FROM $safeTable WHERE $safeColumn = ? LIMIT 1");
    if (!$stmt) {
        ApiResponse::error('No se pudo preparar la validación.', 500);
    }

    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $exists = $result && $result->num_rows > 0;
    $stmt->close();

    if (!$exists) {
        ApiResponse::error($message, 404);
    }
}

function getPerfilImpuesto($db)
{
    $result = $db->query('SELECT impuesto FROM perfil WHERE id_perfil = 1 LIMIT 1');
    if ($result) {
        $row = $result->fetch_assoc();
        if ($row && isset($row['impuesto'])) {
            return floatval($row['impuesto']);
        }
    }

    return 0;
}

function requiredInt($body, $field)
{
    if (!isset($body[$field]) || intval($body[$field]) <= 0) {
        ApiResponse::error($field . ' es requerido y debe ser mayor a 0.', 422);
    }

    return intval($body[$field]);
}

function requiredFloat($body, $field)
{
    if (!isset($body[$field]) || !is_numeric($body[$field])) {
        ApiResponse::error($field . ' es requerido y debe ser numérico.', 422);
    }

    return floatval($body[$field]);
}

function optionalString($body, $field)
{
    return isset($body[$field]) ? trim((string) $body[$field]) : '';
}

function valueOrCurrent($body, $current, $field)
{
    return isset($body[$field]) ? trim((string) $body[$field]) : (isset($current[$field]) ? $current[$field] : '');
}

function normalizeDate($value)
{
    $timestamp = strtotime($value);
    if (!$timestamp) {
        ApiResponse::error('Fecha inválida: ' . $value, 422);
    }

    return date('Y-m-d', $timestamp);
}

function remisionSelect($columns, $userColumns)
{
    $userName = in_array('nombre', $userColumns) ? 'u.nombre' : "CONCAT(u.firstname, ' ', u.lastname)";

    return implode(', ', array(
        'f.id_factura',
        'f.numero_factura',
        'f.fecha_factura',
        'f.id_cliente',
        'f.id_vendedor',
        selectColumn($columns, 'f', 'total_venta', 'total_venta', '0'),
        selectColumn($columns, 'f', 'estado_factura', 'estado_factura', '1'),
        selectColumn($columns, 'f', 'status_fact', 'status_fact', '1'),
        selectColumn($columns, 'f', 'date_create', 'date_create', 'NULL'),
        selectColumn($columns, 'f', 'compra', 'compra', "''"),
        selectColumn($columns, 'f', 'cotizacion', 'cotizacion', "''"),
        selectColumn($columns, 'f', 'doctor', 'doctor', "''"),
        selectColumn($columns, 'f', 'paciente', 'paciente', "''"),
        selectColumn($columns, 'f', 'material', 'material', "''"),
        selectColumn($columns, 'f', 'pago', 'pago', "''"),
        selectColumn($columns, 'f', 'd_factura', 'd_factura', "''"),
        selectColumn($columns, 'f', 'linea_remision', 'linea_remision', "''"),
        selectColumn($columns, 'f', 'observaciones', 'observaciones', "''"),
        'c.nombre_cliente',
        'c.rfc',
        'c.telefono',
        'c.emailpred',
        $userName . ' AS vendedor_nombre',
        selectColumn($userColumns, 'u', 'letra', 'vendedor_letra', "''")
    ));
}

function normalizeProducto($row)
{
    return array(
        'id_producto' => intval($row['id_producto']),
        'clave' => $row['clave'],
        'clave_alterna' => $row['clave_alterna'],
        'descripcion' => $row['descripcion'],
        'existencia' => isset($row['existencia']) ? floatval($row['existencia']) : 0
    );
}

function normalizeRemision($row)
{
    $estado = intval($row['estado_factura']);
    $status = intval($row['status_fact']);

    return array(
        'id_factura' => intval($row['id_factura']),
        'id_remision' => intval($row['id_factura']),
        'numero_factura' => intval($row['numero_factura']),
        'numero_remision' => intval($row['numero_factura']),
        'folio' => trim($row['vendedor_letra'] . '-' . $row['numero_factura'], '-'),
        'fecha_factura' => $row['fecha_factura'],
        'fecha_remision' => $row['fecha_factura'],
        'date_create' => $row['date_create'],
        'id_cliente' => intval($row['id_cliente']),
        'cliente' => array(
            'nombre_cliente' => $row['nombre_cliente'],
            'rfc' => $row['rfc'],
            'telefono' => $row['telefono'],
            'emailpred' => $row['emailpred']
        ),
        'id_vendedor' => intval($row['id_vendedor']),
        'vendedor' => array(
            'nombre' => $row['vendedor_nombre'],
            'letra' => $row['vendedor_letra']
        ),
        'total_venta' => floatval($row['total_venta']),
        'estado_factura' => $estado,
        'estado_texto' => remisionEstadoTexto($estado),
        'status_fact' => $status,
        'status_texto' => $status === 1 ? 'ACTIVA' : 'CANCELADA',
        'compra' => $row['compra'],
        'cotizacion' => $row['cotizacion'],
        'doctor' => $row['doctor'],
        'paciente' => $row['paciente'],
        'material' => $row['material'],
        'pago' => $row['pago'],
        'd_factura' => $row['d_factura'],
        'linea_remision' => $row['linea_remision'],
        'observaciones' => $row['observaciones']
    );
}

function remisionEstadoTexto($estado)
{
    $estados = array(
        0 => 'FACTURADA',
        1 => 'SIN FACTURAR',
        2 => 'REPOSICION',
        3 => 'MUESTRA',
        4 => 'CONSIGNA',
        5 => 'PRESTAMO'
    );

    return isset($estados[$estado]) ? $estados[$estado] : 'DESCONOCIDO';
}

function tableColumns($db, $table)
{
    $columns = array();
    $safeTable = preg_replace('/[^a-zA-Z0-9_]/', '', $table);
    $result = $db->query("SHOW COLUMNS FROM $safeTable");

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $columns[] = $row['Field'];
        }
    }

    return $columns;
}

function selectColumn($columns, $alias, $column, $as, $fallback)
{
    if (in_array($column, $columns)) {
        return "$alias.$column AS $as";
    }

    return "$fallback AS $as";
}

function bindParams($stmt, $types, $params)
{
    if ($types === '') {
        return;
    }

    $refs = array();
    $refs[] = $types;

    foreach ($params as $key => $value) {
        $refs[] = &$params[$key];
    }

    call_user_func_array(array($stmt, 'bind_param'), $refs);
}
