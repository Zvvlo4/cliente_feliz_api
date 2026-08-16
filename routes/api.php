<?php

require_once __DIR__ . "/../controllers/OfertaController.php";
require_once __DIR__ . "/../controllers/PostulacionController.php";

$metodo = $_SERVER["REQUEST_METHOD"];

$ruta = parse_url(
    $_SERVER["REQUEST_URI"],
    PHP_URL_PATH
);

$ruta = str_replace(
    "/cliente_feliz_api",
    "",
    $ruta
);

$ofertaController = new OfertaController();
$postulacionController = new PostulacionController();


if (
    $metodo === "GET" &&
    $ruta === "/api/ofertas"
) {

    $ofertaController->listar();

} elseif (
    $metodo === "POST" &&
    $ruta === "/api/ofertas"
) {

    $ofertaController->crear();

} elseif (
    $metodo === "PUT" &&
    preg_match(
        "#^/api/ofertas/([0-9]+)$#",
        $ruta,
        $coincidencias
    )
) {

    $ofertaController->actualizar(
        $coincidencias[1]
    );

} elseif (
    $metodo === "PATCH" &&
    preg_match(
        "#^/api/ofertas/([0-9]+)/desactivar$#",
        $ruta,
        $coincidencias
    )
) {

    $ofertaController->desactivar(
        $coincidencias[1]
    );

} elseif (
    $metodo === "GET" &&
    preg_match(
        "#^/api/ofertas/([0-9]+)/postulantes$#",
        $ruta,
        $coincidencias
    )
) {

    $postulacionController->listarPorOferta(
        $coincidencias[1]
    );


} elseif (
    $metodo === "POST" &&
    $ruta === "/api/postulaciones"
) {

    $postulacionController->crear();

} elseif (
    $metodo === "GET" &&
    preg_match(
        "#^/api/postulaciones/([0-9]+)$#",
        $ruta,
        $coincidencias
    )
) {

    $postulacionController->obtener(
        $coincidencias[1]
    );

} elseif (
    $metodo === "PATCH" &&
    preg_match(
        "#^/api/postulaciones/([0-9]+)/estado$#",
        $ruta,
        $coincidencias
    )
) {

    $postulacionController->cambiarEstado(
        $coincidencias[1]
    );

} else {

    http_response_code(404);

    echo json_encode([
        "estado" => "error",
        "mensaje" => "Endpoint no encontrado"
    ], JSON_UNESCAPED_UNICODE);
}