<?php

class HistorialEstado
{
    private $conn;
    private $table = "historial_estados";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function crear($postulacion_id, $estado, $comentario)
    {
        $query = "INSERT INTO " . $this->table . "
                  (postulacion_id, estado, comentario)
                  VALUES (:postulacion_id, :estado, :comentario)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":postulacion_id", $postulacion_id);
        $stmt->bindParam(":estado", $estado);
        $stmt->bindParam(":comentario", $comentario);

        return $stmt->execute();
    }

    public function obtenerPorPostulacion($postulacion_id)
    {
        $query = "SELECT
                    id,
                    estado,
                    comentario,
                    created_at
                  FROM " . $this->table . "
                  WHERE postulacion_id = :postulacion_id
                  ORDER BY created_at ASC";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":postulacion_id", $postulacion_id);

        $stmt->execute();

        return $stmt;
    }
}