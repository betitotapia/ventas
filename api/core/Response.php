<?php

class ApiResponse
{
    public static function json($data, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    public static function success($data = array(), $statusCode = 200)
    {
        self::json(array(
            'ok' => true,
            'data' => $data
        ), $statusCode);
    }

    public static function error($message, $statusCode = 400, $details = array())
    {
        self::json(array(
            'ok' => false,
            'error' => array(
                'message' => $message,
                'details' => $details
            )
        ), $statusCode);
    }
}
