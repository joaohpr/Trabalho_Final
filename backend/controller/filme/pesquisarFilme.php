
<?php

require_once __DIR__ . "/../../model/Filme.php";
require_once __DIR__ . "/../../service/Filme_Service.php";

class pesquisarFilme
{
    private Filme_Service $filme_service;

    public function __construct()
    {
        $this->filme_service = new Filme_Service();
    }

    public function pesquisar()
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

        $termo = trim($_POST["termo"] ?? "");

        if ($termo === "") {
            http_response_code(400);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Informe o nome de um filme."
            ]);

            exit;
        }

        try {

            $filmes = $this->filme_service->pesquisarFilmes($termo);

            if (empty($filmes)) {
                echo json_encode([
                    "sucesso" => true,
                    "mensagem" => "Nenhum filme encontrado.",
                    "filmes" => []
                ]);

                exit;
            }

            $resultado = [];

            foreach ($filmes as $filme) {

                $resultado[] = [
                    "idFilme" => $filme->getIdFilme(),
                    "nome" => $filme->getNome(),
                    "idTmdb" => $filme->getIdTmdb(),
                    "notaTmdb" => $filme->getNotaTmdb(),
                    "description" => $filme->getDescription(),
                    "dataLancamento" => $filme->getDataLancamento(),
                    "imagem" => $filme->getImagem()
                ];
            }

            echo json_encode([
                "sucesso" => true,
                "mensagem" => "Pesquisa realizada com sucesso.",
                "filmes" => $resultado
            ]);

        } catch (Throwable $erro) {

            http_response_code(500);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Erro ao realizar a pesquisa."
            ]);
        }
    }
}

$controller = new pesquisarFilme();
$controller->pesquisar();
