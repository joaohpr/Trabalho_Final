
<?php

require_once __DIR__ . "/../../model/Filme.php";
require_once __DIR__ . "/../../service/Filme_Service.php";

class buscarFilmePorId
{
    private Filme_Service $filme_service;

    public function __construct()
    {
        $this->filme_service = new Filme_Service();
    }

    public function buscar()
    {
        header("Content-Type: application/json; charset=utf-8");

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Método de requisição inválido."
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        $idTmdb = filter_input(INPUT_POST, "idTmdb", FILTER_VALIDATE_INT);

        if ($idTmdb === false || $idTmdb === null || $idTmdb <= 0) {
            http_response_code(400);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "ID do filme inválido."
            ], JSON_UNESCAPED_UNICODE);

            exit;
        }

        try {
            $filme = new Filme(null, $idTmdb, null, null, null, null);

            $resultado = $this->filme_service->findFilmeById($filme);

            if ($resultado === false || $resultado === null) {
                http_response_code(404);

                echo json_encode([
                    "sucesso" => false,
                    "mensagem" => "Não foi possível encontrar o filme."
                ], JSON_UNESCAPED_UNICODE);

                exit;
            }

            echo json_encode([
                "sucesso" => true,
                "mensagem" => "Filme encontrado.",
                "filme" => $resultado
            ], JSON_UNESCAPED_UNICODE);

        } catch (Throwable $erro) {
            error_log("Erro ao buscar filme por ID: " . $erro->getMessage());

            http_response_code(500);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Erro ao buscar os detalhes do filme."
            ], JSON_UNESCAPED_UNICODE);
        }
    }
}

$controller = new buscarFilmePorId();
$controller->buscar();

