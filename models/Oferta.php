<?php

class Oferta
{
    private $conn;
    private $table = "ofertas";

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function obtenerActivas()
    {
        $query = "SELECT id, titulo, descripcion, ubicacion, activa, created_at, updated_at
                  FROM " . $this->table . "
                  WHERE activa = 1
                  ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function crear($titulo, $descripcion, $ubicacion)
    {
        $query = "INSERT INTO " . $this->table . "
                  (titulo, descripcion, ubicacion)
                  VALUES (:titulo, :descripcion, :ubicacion)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":descripcion", $descripcion);
        $stmt->bindParam(":ubicacion", $ubicacion);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }

        return false;
    }

    public function actualizar($id, $titulo, $descripcion, $ubicacion)
    {
        $query = "UPDATE " . $this->table . "
                  SET titulo = :titulo,
                      descripcion = :descripcion,
                      ubicacion = :ubicacion
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":titulo", $titulo);
        $stmt->bindParam(":descripcion", $descripcion);
        $stmt->bindParam(":ubicacion", $ubicacion);
        $stmt->bindParam(":id", $id);

        return $stmt->execute();
    }

    public function desactivar($id)
    {
        $query = "UPDATE " . $this->table . "
                  SET activa = 0
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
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