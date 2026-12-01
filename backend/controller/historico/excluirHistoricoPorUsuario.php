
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

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {

        http_response_code(405);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Método de requisição inválido."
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

    $resultado = $historico_service
        ->excluirHistoricoPorUsuario($usuario);

    echo json_encode([
        "sucesso" => (bool) $resultado,
        "mensagem" => $resultado
            ? "Histórico excluído com sucesso."
            : "Não foi possível excluir o histórico."
    ]);

} catch (Throwable $erro) {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao excluir histórico."
    ]);

}
