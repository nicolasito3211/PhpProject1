<?php
// utils/Helper.php
// Utilidad para enviar respuestas JSON uniformes.

class Helper {
    // Envía JSON con cabeceras apropiadas.
    public static function jsonResponse($statusCode, $payload) {
        http_response_code($statusCode);
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
        exit;
    }
}
