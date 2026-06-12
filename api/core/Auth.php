<?php

class ApiAuth
{
    const TOKEN_TTL_SECONDS = 604800;

    public static function login($db, $userName, $password)
    {
        $columns = self::userColumns($db);
        $nameSelect = in_array('nombre', $columns) ? 'nombre' : "CONCAT(firstname, ' ', lastname) AS nombre";
        $statusSelect = in_array('status', $columns) ? ', status' : '';

        $stmt = $db->prepare("SELECT user_id, user_name, user_email, user_password_hash, $nameSelect$statusSelect FROM users WHERE user_name = ? OR user_email = ? LIMIT 1");
        if (!$stmt) {
            ApiResponse::error('No se pudo preparar la consulta de autenticación.', 500);
        }

        $stmt->bind_param('ss', $userName, $userName);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        if (!$user || !password_verify($password, $user['user_password_hash'])) {
            ApiResponse::error('Usuario y/o contraseña no coinciden.', 401);
        }

        if (isset($user['status']) && intval($user['status']) !== 1) {
            ApiResponse::error('Tu usuario se encuentra desactivado. Contacta al administrador.', 403);
        }

        unset($user['user_password_hash']);
        unset($user['status']);

        return array(
            'token' => self::createToken($user),
            'token_type' => 'Bearer',
            'expires_in' => self::TOKEN_TTL_SECONDS,
            'user' => $user
        );
    }

    public static function requireUser()
    {
        $token = ApiRequest::bearerToken();

        if (!$token) {
            ApiResponse::error('Token de autenticación requerido.', 401);
        }

        $payload = self::verifyToken($token);

        if (!$payload) {
            ApiResponse::error('Token inválido o expirado.', 401);
        }

        return $payload;
    }

    private static function createToken($user)
    {
        $payload = array(
            'user_id' => intval($user['user_id']),
            'user_name' => $user['user_name'],
            'user_email' => $user['user_email'],
            'nombre' => isset($user['nombre']) ? $user['nombre'] : null,
            'exp' => time() + self::TOKEN_TTL_SECONDS
        );

        $payloadEncoded = self::base64UrlEncode(json_encode($payload));
        $signature = hash_hmac('sha256', $payloadEncoded, self::secret(), true);

        return $payloadEncoded . '.' . self::base64UrlEncode($signature);
    }

    private static function verifyToken($token)
    {
        $parts = explode('.', $token);

        if (count($parts) !== 2) {
            return null;
        }

        list($payloadEncoded, $signatureEncoded) = $parts;
        $expected = self::base64UrlEncode(hash_hmac('sha256', $payloadEncoded, self::secret(), true));

        if (!hash_equals($expected, $signatureEncoded)) {
            return null;
        }

        $payload = json_decode(self::base64UrlDecode($payloadEncoded), true);

        if (!is_array($payload) || !isset($payload['exp']) || intval($payload['exp']) < time()) {
            return null;
        }

        return $payload;
    }

    private static function secret()
    {
        $configuredSecret = getenv('VENTAS_API_SECRET');

        if ($configuredSecret) {
            return $configuredSecret;
        }

        return hash('sha256', DB_HOST . DB_USER . DB_PASS . DB_NAME);
    }

    private static function userColumns($db)
    {
        $columns = array();
        $result = $db->query('SHOW COLUMNS FROM users');

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $columns[] = $row['Field'];
            }
        }

        return $columns;
    }

    private static function base64UrlEncode($value)
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private static function base64UrlDecode($value)
    {
        return base64_decode(strtr($value, '-_', '+/'));
    }
}
