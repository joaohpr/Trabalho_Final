<?php

// 1. Incluir os arquivos necessários
require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../model/Filme.php";
require_once __DIR__ . "/../../model/Curtido.php";
require_once __DIR__ . "/../../service/Curtido_Service.php";

// 2. Iniciar sessão
session_start();

// 3. Definir resposta JSON
header("Content-Type: application/json; charset=UTF-8");

try {

    // 4. Verificar autenticação
    if (!isset($_SESSION["idUsuario"])) {
        http_response_code(401);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "Usuário não autenticado."
        ]);

        exit;
    }

    // 5. Receber dados do formulário
    $idFilme = $_POST["idFilme"] ?? null;

    // 6. Validar dados recebidos
    if (!is_numeric($idFilme) || $idFilme <= 0) {
        http_response_code(400);

        echo json_encode([
            "sucesso" => false,
            "mensagem" => "ID do filme inválido."
        ]);

        exit;
    }

    // 7. Instanciar os objetos
    $usuario = new Usuario(
        $_SESSION["idUsuario"],
        null,
        null,
        null
    );

    // A construção de Filme depende do seu Model.
    // Não podemos presumir os parâmetros do construtor.

    // 8. Instanciar Service
    $curtido_service = new Curtido_Service();

    // 9. Chamar o método do Service
    // A chamada depende da assinatura de cadastrarCurtido().

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro interno ao processar a solicitação."
    ]);
}