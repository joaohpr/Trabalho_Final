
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

        // Verificar método da requisição
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Método de requisição inválido."
            ]);

            exit;
        }

        // Receber dados do formulário
        $termo = trim($_POST["termo"] ?? "");

        $generos = $_POST["generos"] ?? [];

        $dataInicial = $_POST["dataInicial"] ?? null;
        $dataFinal = $_POST["dataFinal"] ?? null;

        // Validar termo da pesquisa
        if ($termo === "") {
            http_response_code(400);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Informe o nome de um filme."
            ]);

            exit;
        }

        // Validar gêneros
        if (!is_array($generos)) {
            http_response_code(400);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Gêneros inválidos."
            ]);

            exit;
        }

        // Validar datas
        if (
            ($dataInicial !== null && $dataInicial !== "" &&
                !DateTime::createFromFormat("Y-m-d", $dataInicial)) ||
            ($dataFinal !== null && $dataFinal !== "" &&
                !DateTime::createFromFormat("Y-m-d", $dataFinal))
        ) {
            http_response_code(400);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Data inválida."
            ]);

            exit;
        }

        if (
            !empty($dataInicial) &&
            !empty($dataFinal) &&
            $dataInicial > $dataFinal
        ) {
            http_response_code(400);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "A data inicial não pode ser posterior à data final."
            ]);

            exit;
        }

        try {

            // Executar pesquisa
            $filmes = $this->filme_service->pesquisarFilmes(
                $termo,
                $generos,
                $dataInicial,
                $dataFinal
            );

            if (empty($filmes)) {
                echo json_encode([
                    "sucesso" => true,
                    "mensagem" => "Nenhum filme encontrado.",
                    "filmes" => []
                ]);

                exit;
            }

            // Organizar resultados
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

