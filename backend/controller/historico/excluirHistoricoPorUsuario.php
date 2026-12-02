
<?php

session_start();

require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../service/Historico_Pesquisa_Service.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    if (!isset($_SESSION["usuario"]["idUsuario"])) {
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

    $usuario = new Usuario(
        $_SESSION["usuario"]["idUsuario"],
        null,
        null,
        null
    );

    $historico_service = new Historico_Pesquisa_Service();

    $resultado = $historico_service
        ->excluirHistoricoPorUsuario($usuario);

    if (!$resultado) {
        throw new RuntimeException("Não foi possível excluir o histórico.");
    }

    echo json_encode([
        "sucesso" => true,
        "mensagem" => "Histórico limpo com sucesso."
    ]);

} catch (Throwable $erro) {

    error_log("Erro ao limpar histórico: " . $erro->getMessage());

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao limpar o histórico."
    ]);
}
