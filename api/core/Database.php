<?php

require_once __DIR__ . '/../../config/db.php';

class ApiDatabase
{
    public static function connection()
    {
        $connection = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        if ($connection->connect_errno) {
            ApiResponse::error('No se pudo conectar a la base de datos.', 500);
        }

        if (!$connection->set_charset('utf8mb4')) {
            ApiResponse::error('No se pudo configurar la codificación de la base de datos.', 500);
        }

        return $connection;
    }
}
