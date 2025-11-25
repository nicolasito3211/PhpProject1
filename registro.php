<?php
// registro.php
// Servicio: registro de usuario.
// Método: POST
// Body JSON esperado: { "username": "usuario", "password": "contraseña" }
header("Content-Type: application/json");
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/utils/Helper.php";

$input = json_decode(file_get_contents("php://input"), true);

// Validaciones básicas
if (!$input || empty($input['username']) || empty($input['password'])) {
    Helper::jsonResponse(400, ["status" => "error", "message" => "Campos 'username' y 'password' son obligatorios"]);
}

$username = trim($input['username']);
$password_plain = $input['password'];

try {
    $db = new Database();
    $pdo = $db->connect();

    // Verificar si ya existe el usuario
    $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE username = :username");
    $stmt->execute(["username" => $username]);

    if ($stmt->rowCount() > 0) {
        Helper::jsonResponse(409, ["status" => "error", "message" => "El usuario ya existe"]);
    }

    // Hashear contraseña con bcrypt
    $password_hash = password_hash($password_plain, PASSWORD_BCRYPT);

    // Insertar usuario
    $insert = $pdo->prepare("INSERT INTO usuarios (username, password) VALUES (:username, :password)");
    $insert->execute(["username" => $username, "password" => $password_hash]);

    Helper::jsonResponse(201, ["status" => "success", "message" => "Registro exitoso"]);
} catch (Exception $e) {
    // En desarrollo puedes loguear $e->getMessage(); aquí enviamos mensaje genérico.
    Helper::jsonResponse(500, ["status" => "error", "message" => "Error interno del servidor"]);
}
