
<?php

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../service/Avaliacao_Service.php";

class listarAvaliacoesPorUsuario
{
    private Avaliacao_Service $avaliacao_service;

    public function __construct()
    {
        $this->avaliacao_service = new Avaliacao_Service();
    }

    private function responder($sucesso, $mensagem, $avaliacoes = [], $status = 200)
    {
        http_response_code($status);

        echo json_encode([
            "sucesso" => $sucesso,
            "mensagem" => $mensagem,
            "avaliacoes" => $avaliacoes
        ]);

        exit;
    }

    public function listar()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER["REQUEST_METHOD"] !== "GET") {
            $this->responder(
                false,
                "Método de requisição inválido.",
                [],
                405
            );
        }

        if (!isset($_SESSION["usuario"]["idUsuario"])) {
            $this->responder(
                false,
                "Usuário não autenticado.",
                [],
                401
            );
        }

        $idUsuario = filter_var(
            $_SESSION["usuario"]["idUsuario"],
            FILTER_VALIDATE_INT
        );

        if ($idUsuario === false || $idUsuario <= 0) {
            $this->responder(
                false,
                "Sessão de usuário inválida.",
                [],
                401
            );
        }

        try {

            $usuario = new Usuario(
                $idUsuario,
                null,
                null,
                null
            );

            $avaliacoes = $this->avaliacao_service
                ->findAvaliacaoByUsuario($usuario);

            $this->responder(
                true,
                "Avaliações consultadas com sucesso.",
                $avaliacoes ?? []
            );

        } catch (Throwable $erro) {

            $this->responder(
                false,
                "Erro ao consultar as avaliações.",
                [],
                500
            );

        }
    }
}

$controller = new listarAvaliacoesPorUsuario();
$controller->listar();

?>
