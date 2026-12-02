
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "domain" => "",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    session_start();
}

require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../service/Historico_Pesquisa_Service.php";

header("Content-Type: application/json; charset=UTF-8");

try {

    if (
        !isset($_SESSION["usuario"]["idUsuario"]) ||
        !is_numeric($_SESSION["usuario"]["idUsuario"]) ||
        (int) $_SESSION["usuario"]["idUsuario"] <= 0
    ) {
        http_response_code(401);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Usuário não autenticado."
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    if ($_SERVER["REQUEST_METHOD"] !== "GET") {
        http_response_code(405);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Método de requisição inválido."
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    $pagina = filter_input(INPUT_GET, "pagina", FILTER_VALIDATE_INT);

    if ($pagina === false || $pagina === null || $pagina < 1) {
        $pagina = 1;
    }

    $usuario = new Usuario(
        (int) $_SESSION["usuario"]["idUsuario"],
        null,
        null,
        null
    );

    $historico_service = new Historico_Pesquisa_Service();

    $resultado = $historico_service->readHistoricoPorUsuarioPaginado(
        $usuario,
        $pagina,
        5
    );

    if ($resultado === false) {
        http_response_code(400);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Não foi possível consultar o histórico."
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    echo json_encode([
        "sucesso" => true,
        "historicos" => $resultado["historicos"],
        "paginaAtual" => $resultado["paginaAtual"],
        "totalPaginas" => $resultado["totalPaginas"],
        "totalHistoricos" => $resultado["totalHistoricos"]
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $erro) {

    error_log(
        "Erro ao consultar histórico: " . $erro->getMessage()
    );

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao consultar histórico."
    ], JSON_UNESCAPED_UNICODE);
}

?>
