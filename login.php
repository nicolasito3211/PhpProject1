<?php
// login.php
// Servicio: inicio de sesión.
// Método: POST
// Body JSON esperado: { "username": "usuario", "password": "contraseña" }
header("Content-Type: application/json");
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/utils/Helper.php";

$input = json_decode(file_get_contents("php://input"), true);

if (!$input || empty($input['username']) || empty($input['password'])) {
    Helper::jsonResponse(400, ["status" => "error", "message" => "Campos 'username' y 'password' son obligatorios"]);
}

$username = trim($input['username']);
$password_plain = $input['password'];

try {
    $db = new Database();
    $pdo = $db->connect();

    // Buscar usuario por username
    $stmt = $pdo->prepare("SELECT id, password FROM usuarios WHERE username = :username");
    $stmt->execute(["username" => $username]);

    if ($stmt->rowCount() === 0) {
        Helper::jsonResponse(404, ["status" => "error", "message" => "Usuario no encontrado"]);
    }

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verificar contraseña
    if (password_verify($password_plain, $user['password'])) {
        // Autenticación satisfactoria. Aquí podrías crear un token JWT más adelante.
        Helper::jsonResponse(200, ["status" => "success", "message" => "Autenticación satisfactoria", "user_id" => $user['id']]);
    } else {
        Helper::jsonResponse(401, ["status" => "error", "message" => "Error en la autenticación"]);
    }
} catch (Exception $e) {
    Helper::jsonResponse(500, ["status" => "error", "message" => "Error interno del servidor"]);
}
