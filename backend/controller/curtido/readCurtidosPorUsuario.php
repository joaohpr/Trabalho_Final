
<?php

session_start();

require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../service/Curtido_Service.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    if (!isset($_SESSION["idUsuario"])) {
        http_response_code(401);
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Usuário não autenticado."
        ]);
        exit;
    }

    $usuario = new Usuario(
        $_SESSION["idUsuario"],
        null,
        null,
        null
    );

    $curtido_service = new Curtido_Service();

    $curtidos = $curtido_service
        ->readCurtidosPorUsuario($usuario);

    echo json_encode([
        "sucesso" => true,
        "curtidos" => $curtidos ?? []
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao consultar filmes curtidos."
    ]);
}
