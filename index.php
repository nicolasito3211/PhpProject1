<?php
// esto por el momento 
// index.php - Router simple.
// Llama a /registro o /login (sin .php) si quieres, o usa directamente los archivos.

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = '/servicio_api'; // ajusta si tu carpeta tiene otro nombre
$path = substr($uri, strlen($base));

switch ($path) {
    case '/registro':
    case '/registro.php':
        require __DIR__ . '/registro.php';
        break;
    case '/login':
    case '/login.php':
        require __DIR__ . '/login.php';
        break;
    default:
        header("Content-Type: application/json; charset=utf-8");
        echo json_encode(["status" => "error", "message" => "Ruta no encontrada"]);
}
