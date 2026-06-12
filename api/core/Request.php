<?php

class ApiRequest
{
    public static function json()
    {
        $rawBody = file_get_contents('php://input');

        if ($rawBody === false || trim($rawBody) === '') {
            return array();
        }

        $data = json_decode($rawBody, true);

        if (!is_array($data)) {
            ApiResponse::error('El cuerpo de la petición debe ser JSON válido.', 400);
        }

        return $data;
    }

    public static function bearerToken()
    {
        $header = self::authorizationHeader();

        if (!$header || stripos($header, 'Bearer ') !== 0) {
            return null;
        }

        return trim(substr($header, 7));
    }

    private static function authorizationHeader()
    {
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            return $_SERVER['HTTP_AUTHORIZATION'];
        }

        if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            return $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }

        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            foreach ($headers as $name => $value) {
                if (strtolower($name) === 'authorization') {
                    return $value;
                }
            }
        }

        return null;
    }
}
