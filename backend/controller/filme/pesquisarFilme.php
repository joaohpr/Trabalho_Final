
<?php

session_start();

require_once __DIR__ . "/../../model/Filme.php";
require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../model/Historico_Pesquisa.php";

require_once __DIR__ . "/../../service/Filme_Service.php";
require_once __DIR__ . "/../../service/Historico_Pesquisa_Service.php";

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

            // Registrar histórico somente para usuários autenticados.
            if (isset($_SESSION["usuario"]["idUsuario"])) {

                try {

                    $usuario = new Usuario(
                        $_SESSION["usuario"]["idUsuario"],
                        null,
                        null,
                        null
                    );

                    $historico_service = new Historico_Pesquisa_Service();

                    foreach ($filmes as $filme) {

                        if (
                            !($filme instanceof Filme) ||
                            !is_numeric($filme->getIdFilme()) ||
                            $filme->getIdFilme() <= 0
                        ) {
                            continue;
                        }

                        $historico = new Historico_Pesquisa(
                            null,
                            $termo,
                            date("Y-m-d H:i:s"),
                            $filme,
                            $usuario
                        );

                        $historico_service->cadastrarHistorico($historico);
                    }

                } catch (Throwable $erroHistorico) {

                    error_log(
                        "Erro ao registrar histórico: " .
                        $erroHistorico->getMessage()
                    );
                }
            }

            // Organizar resultados para o frontend.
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

            error_log(
                "Erro ao pesquisar filmes: " . $erro->getMessage()
            );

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
