<?php

require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/Oferta.php";

class OfertaController
{
    public function listar()
    {
        $database = new Database();
        $db = $database->conectar();

        $oferta = new Oferta($db);
        $resultado = $oferta->obtenerActivas();

        $ofertas = $resultado->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);

        echo json_encode([
            "estado" => "ok",
            "total" => count($ofertas),
            "ofertas" => $ofertas
        ], JSON_UNESCAPED_UNICODE);
    }

    public function crear()
    {
        $datos = json_decode(file_get_contents("php://input"), true);

        if (
            empty($datos["titulo"]) ||
            empty($datos["descripcion"]) ||
            empty($datos["ubicacion"])
        ) {
            http_response_code(400);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "Título, descripción y ubicación son obligatorios"
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $database = new Database();
        $db = $database->conectar();

        $oferta = new Oferta($db);

        $id = $oferta->crear(
            $datos["titulo"],
            $datos["descripcion"],
            $datos["ubicacion"]
        );

        if ($id) {
            http_response_code(201);

            echo json_encode([
                "estado" => "ok",
                "mensaje" => "Oferta creada correctamente",
                "id" => $id
            ], JSON_UNESCAPED_UNICODE);

        } else {
            http_response_code(500);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "No fue posible crear la oferta"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function actualizar($id)
    {
        $datos = json_decode(file_get_contents("php://input"), true);

        if (
            empty($datos["titulo"]) ||
            empty($datos["descripcion"]) ||
            empty($datos["ubicacion"])
        ) {
            http_response_code(400);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "Título, descripción y ubicación son obligatorios"
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $database = new Database();
        $db = $database->conectar();

        $oferta = new Oferta($db);

        if (!$oferta->existe($id)) {
            http_response_code(404);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "Oferta no encontrada"
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $resultado = $oferta->actualizar(
            $id,
            $datos["titulo"],
            $datos["descripcion"],
            $datos["ubicacion"]
        );

        if ($resultado) {
            http_response_code(200);

            echo json_encode([
                "estado" => "ok",
                "mensaje" => "Oferta actualizada correctamente"
            ], JSON_UNESCAPED_UNICODE);

        } else {
            http_response_code(500);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "No fue posible actualizar la oferta"
            ], JSON_UNESCAPED_UNICODE);
        }
    }

    public function desactivar($id)
    {
        $database = new Database();
        $db = $database->conectar();

        $oferta = new Oferta($db);

        if (!$oferta->existe($id)) {
            http_response_code(404);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "Oferta no encontrada"
            ], JSON_UNESCAPED_UNICODE);

            return;
        }

        $resultado = $oferta->desactivar($id);

        if ($resultado) {
            http_response_code(200);

            echo json_encode([
                "estado" => "ok",
                "mensaje" => "Oferta desactivada correctamente"
            ], JSON_UNESCAPED_UNICODE);

        } else {
            http_response_code(500);

            echo json_encode([
                "estado" => "error",
                "mensaje" => "No fue posible desactivar la oferta"
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}