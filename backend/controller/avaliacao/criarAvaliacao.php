
<?php

require_once __DIR__ . "/../../model/Avaliacao.php";
require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../model/Filme.php";
require_once __DIR__ . "/../../service/Avaliacao_Service.php";

class criarAvaliacao
{
    private Avaliacao_Service $avaliacao_service;

    public function __construct()
    {
        $this->avaliacao_service = new Avaliacao_Service();
    }

    public function criar()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            exit(json_encode([
                "sucesso" => false,
                "mensagem" => "Método de requisição inválido."
            ]));
        }

        if (!isset($_SESSION["idUsuario"])) {
            http_response_code(401);
            exit(json_encode([
                "sucesso" => false,
                "mensagem" => "Usuário não autenticado."
            ]));
        }

        $idUsuario = $_SESSION["idUsuario"];
        $idFilme = $_POST["idFilme"] ?? null;
        $nota = $_POST["nota"] ?? null;
        $comentario = $_POST["comentario"] ?? null;

        if (!is_numeric($idFilme) || $idFilme <= 0) {
            exit(json_encode([
                "sucesso" => false,
                "mensagem" => "ID do filme inválido."
            ]));
        }

        // Cria o objeto Usuario.
        $usuario = new Usuario($idUsuario, null, null, null);

        // Cria o objeto Filme.
        $filme = new Filme(null, null, null, null, null, null);
        $filme->setIdFilme($idFilme);

        // Cria o objeto Avaliacao.
        $avaliacao = new Avaliacao(
            $usuario,
            $filme,
            $nota,
            $comentario,
            date("Y-m-d H:i:s")
        );

        $resultado = $this->avaliacao_service
            ->cadastrarAvaliacao($avaliacao);

        if ($resultado) {
            exit(json_encode([
                "sucesso" => true,
                "mensagem" => "Avaliação cadastrada com sucesso."
            ]));
        }

        exit(json_encode([
            "sucesso" => false,
            "mensagem" => "Não foi possível cadastrar a avaliação."
        ]));
    }
}

$controller = new criarAvaliacao();
$controller->criar();

?>
