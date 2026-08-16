<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Postulacion.php";
require_once __DIR__ . "/../models/HistorialEstado.php";
require_once __DIR__ . "/../models/Oferta.php";

class PostulacionController
{
    public function crear()
    {
        $datos = json_decode(file_get_contents("php://input"), true);

        if (
            empty($datos["candidato_id"]) ||
            empty($datos["oferta_id"])
        ) {
            http_response_code(400);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "candidato_id y oferta_id son obligatorios"
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $database = new Database();
        $db = $database->conectar();

        $oferta = new Oferta($db);

        if (!$oferta->existe($datos["oferta_id"])) {
            http_response_code(404);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "La oferta indicada no existe"
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $postulacion = new Postulacion($db);

        if (
            $postulacion->existePostulacion(
                $datos["candidato_id"],
                $datos["oferta_id"]
            )
        ) {
            http_response_code(409);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "El candidato ya postuló a esta oferta"
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $id = $postulacion->crear(
            $datos["candidato_id"],
            $datos["oferta_id"]
        );

        if ($id) {
            http_response_code(201);

            echo json_encode([
                "estado" => "ok",
                "mensaje" => "Postulación creada correctamente",
                "id" => $id,
                "estado_postulacion" => "Postulando"
            ], JSON_UNESCAPED_UNICODE);

        } else {
            http_response_code(500);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "No fue posible registrar la postulación"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function obtener($id)
    {
        $database = new Database();
        $db = $database->conectar();

        $postulacion = new Postulacion($db);

        if (!$postulacion->existe($id)) {
            http_response_code(404);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "Postulación no encontrada"
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $resultado = $postulacion->obtenerPorId($id);
        $datos = $resultado->fetch(PDO::FETCH_ASSOC);

        $historialModel = new HistorialEstado($db);

        $historial = $historialModel
            ->obtenerPorPostulacion($id)
            ->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);

        echo json_encode([
            "estado" => "ok",
            "postulacion" => $datos,
            "comentarios" => $historial
        ], JSON_UNESCAPED_UNICODE);
    }

    public function listarPorOferta($oferta_id)
    {
        $database = new Database();
        $db = $database->conectar();

        $postulacion = new Postulacion($db);

        $resultado = $postulacion->obtenerPorOferta($oferta_id);

        $postulantes = $resultado->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);

        echo json_encode([
            "estado" => "ok",
            "total" => count($postulantes),
            "postulantes" => $postulantes
        ], JSON_UNESCAPED_UNICODE);
    }

    public function cambiarEstado($id)
    {
        $datos = json_decode(file_get_contents("php://input"), true);

        if (empty($datos["estado"])) {
            http_response_code(400);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "El estado es obligatorio"
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $estadosPermitidos = [
            "Postulando",
            "Revisando",
            "Entrevista Psicológica",
            "Entrevista Personal",
            "Seleccionado",
            "Descartado"
        ];

        if (!in_array($datos["estado"], $estadosPermitidos)) {
            http_response_code(400);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "Estado de postulación no válido"
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $comentario = $datos["comentario"] ?? "";

        $database = new Database();
        $db = $database->conectar();

        $postulacion = new Postulacion($db);

        if (!$postulacion->existe($id)) {
            http_response_code(404);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "Postulación no encontrada"
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        try {
            $db->beginTransaction();

            $postulacion->actualizarEstado(
                $id,
                $datos["estado"]
            );

            $historial = new HistorialEstado($db);

            $historial->crear(
                $id,
                $datos["estado"],
                $comentario
            );

            $db->commit();

            http_response_code(200);

            echo json_encode([
                "estado" => "ok",
                "mensaje" => "Estado actualizado correctamente"
            ], JSON_UNESCAPED_UNICODE);

        } catch (Exception $e) {

            if ($db->inTransaction()) {
                $db->rollBack();
            }

            http_response_code(500);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "No fue posible actualizar el estado"
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}