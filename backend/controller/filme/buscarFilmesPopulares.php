
<?php

require_once __DIR__ . "/../../service/Filme_Service.php";

class buscarFilmesPopulares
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
            ]);

            exit;
        }

        try {

            $filmes = $this->filme_service->findPopularFilmes();

            if (empty($filmes)) {
                echo json_encode([
                    "sucesso" => true,
                    "mensagem" => "Nenhum filme popular encontrado.",
                    "filmes" => []
                ]);

                exit;
            }

            echo json_encode([
                "sucesso" => true,
                "mensagem" => "Filmes populares encontrados.",
                "filmes" => $filmes
            ]);

        } catch (Throwable $erro) {

            http_response_code(500);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Erro ao buscar filmes populares."
            ]);
        }
    }
}

$controller = new buscarFilmesPopulares();
$controller->buscar();
