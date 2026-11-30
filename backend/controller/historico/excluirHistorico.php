
<?php

session_start();

require_once __DIR__ . "../../../service/Historico_Pesquisa_Service.php";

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

    $idHistorico = $_POST["idHistorico"] ?? null;

    if (!is_numeric($idHistorico) || $idHistorico <= 0) {
        http_response_code(400);
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "ID do histórico inválido."
        ]);
        exit;
    }

    $historico_service = new Historico_Pesquisa_Service();

    $resultado = $historico_service
        ->excluirHistorico($idHistorico);

    echo json_encode([
        "sucesso" => $resultado,
        "mensagem" => $resultado
            ? "Registro excluído."
            : "Não foi possível excluir o registro."
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao excluir histórico."
    ]);
}
