<?php
// config/database.php
// Clase simple para conectar a la base de datos MySQL usando PDO.

class Database {
    private $host = "localhost";
    private $dbname = "api_usuarios"; // nombre de la BD 
    private $user = "root";
    private $pass = "";

    // Devuelve la conexión PDO o detiene el script si hay error.
    public function connect() {
        try {
            $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset=utf8mb4";
            $pdo = new PDO($dsn, $this->user, $this->pass);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $pdo;
        } catch (PDOException $e) {
            // Mensaje genérico .
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Error de conexión a la base de datos"]);
            exit;
        }
    }
}
