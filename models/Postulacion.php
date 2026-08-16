<?php

class Postulacion
{
    private $conn;
    private $table = "postulaciones";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function crear($candidato_id, $oferta_id)
    {
        $query = "INSERT INTO " . $this->table . "
                  (candidato_id, oferta_id, estado)
                  VALUES (:candidato_id, :oferta_id, 'Postulando')";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":candidato_id", $candidato_id);
        $stmt->bindParam(":oferta_id", $oferta_id);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function existePostulacion($candidato_id, $oferta_id)
    {
        $query = "SELECT id
                  FROM " . $this->table . "
                  WHERE candidato_id = :candidato_id
                  AND oferta_id = :oferta_id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":candidato_id", $candidato_id);
        $stmt->bindParam(":oferta_id", $oferta_id);

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    public function obtenerPorId($id)
    {
        $query = "SELECT
                    p.id,
                    p.candidato_id,
                    p.oferta_id,
                    p.estado,
                    p.created_at,
                    u.nombre AS candidato,
                    u.email,
                    o.titulo AS oferta
                  FROM postulaciones p
                  INNER JOIN usuarios u
                    ON p.candidato_id = u.id
                  INNER JOIN ofertas o
                    ON p.oferta_id = o.id
                  WHERE p.id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        $stmt->execute();

        return $stmt;
    }

    public function obtenerPorOferta($oferta_id)
    {
        $query = "SELECT
                    p.id,
                    p.estado,
                    p.created_at,
                    u.id AS candidato_id,
                    u.nombre AS candidato,
                    u.email
                  FROM postulaciones p
                  INNER JOIN usuarios u
                    ON p.candidato_id = u.id
                  WHERE p.oferta_id = :oferta_id
                  ORDER BY p.created_at DESC";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":oferta_id", $oferta_id);

        $stmt->execute();

        return $stmt;
    }

    public function actualizarEstado($id, $estado)
    {
        $query = "UPDATE " . $this->table . "
                  SET estado = :estado
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":estado", $estado);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function existe($id)
    {
        $query = "SELECT id
                  FROM " . $this->table . "
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":id", $id);

        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}