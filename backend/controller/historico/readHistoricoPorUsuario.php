
<?php

session_start();

require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../service/Historico_Pesquisa_Service.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    if (
        !isset($_SESSION["usuario"]["idUsuario"]) ||
        !is_numeric($_SESSION["usuario"]["idUsuario"]) ||
        $_SESSION["usuario"]["idUsuario"] <= 0
    ) {

        http_response_code(401);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Usuário não autenticado."
        ]);

        exit;
    }

    $idUsuario = (int) $_SESSION["usuario"]["idUsuario"];

    $usuario = new Usuario(
        $idUsuario,
        null,
        null,
        null
    );

    $historico_service = new Historico_Pesquisa_Service();

    $historicos = $historico_service
        ->readHistoricoPorUsuario($usuario);

    if ($historicos === false) {

        http_response_code(400);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Não foi possível consultar o histórico."
        ]);

        exit;
    }

    echo json_encode([
        "sucesso" => true,
        "historicos" => $historicos ?? []
    ]);

} catch (Throwable $erro) {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao consultar histórico."
    ]);

}
