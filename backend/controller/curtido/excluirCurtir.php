
<?php

session_start();

require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../model/Filme.php";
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

    $idFilme = $_POST["idFilme"] ?? null;

    if (!is_numeric($idFilme) || $idFilme <= 0) {
        http_response_code(400);
        echo json_encode([
            "sucesso" => false,
            "mensagem" => "ID do filme inválido."
        ]);
        exit;
    }

    $usuario = new Usuario(
        $_SESSION["idUsuario"],
        null,
        null,
        null
    );

    $filme = new Filme(
        null,
        null,
        null,
        null,
        null,
        null
    );

    $filme->setIdFilme((int) $idFilme);

    $curtido_service = new Curtido_Service();

    $resultado = $curtido_service
        ->excluirCurtidoPorUsuarioFilme($usuario, $filme);

    echo json_encode([
        "sucesso" => $resultado,
        "mensagem" => $resultado
            ? "Curtida removida com sucesso."
            : "Não foi possível remover a curtida."
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro ao remover curtida."
    ]);
}
