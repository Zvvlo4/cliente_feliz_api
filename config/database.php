<?php

class Database
{
    private $host = "localhost";
    private $db_name = "cliente_feliz";
    private $username = "root";
    private $password = "";
    private $connection;

    public function conectar()
    {
        $this->connection = null;

        try {
            $this->connection = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->connection->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

        } catch (PDOException $e) {

            http_response_code(500);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "Error de conexión a la base de datos"
            ], JSON_UNESCAPED_UNICODE);
        }

        return $this->connection;
    }
}