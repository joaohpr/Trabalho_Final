
<?php

require_once __DIR__ . "/../../model/Avaliacao.php";
require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../model/Filme.php";
require_once __DIR__ . "/../../service/Avaliacao_Service.php";

class deletarAvaliacao
{
    private Avaliacao_Service $avaliacao_service;

    public function __construct()
    {
        $this->avaliacao_service = new Avaliacao_Service();
    }

    public function deletar()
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

        $idAvaliacao = $_POST["idAvaliacao"] ?? null;

        if (!is_numeric($idAvaliacao) || $idAvaliacao <= 0) {
            exit(json_encode([
                "sucesso" => false,
                "mensagem" => "ID da avaliação inválido."
            ]));
        }

        $idUsuario = $_SESSION["idUsuario"];

        // Cria os objetos necessários para buscar a avaliação.
        $usuario = new Usuario($idUsuario, null, null, null);
        $filme = new Filme(null, null, null, null, null, null);

        $avaliacaoBusca = new Avaliacao(
            $usuario,
            $filme,
            null,
            null,
            null,
            $idAvaliacao
        );

        $dadosAvaliacao = $this->avaliacao_service
            ->findAvaliacaoById($avaliacaoBusca);

        if (!$dadosAvaliacao) {
            exit(json_encode([
                "sucesso" => false,
                "mensagem" => "Avaliação não encontrada."
            ]));
        }

        // Verifica se a avaliação pertence ao usuário autenticado.
        if ($dadosAvaliacao["Usuario_id"] != $idUsuario) {
            http_response_code(403);
            exit(json_encode([
                "sucesso" => false,
                "mensagem" => "Você não pode excluir esta avaliação."
            ]));
        }

        // Recupera o filme associado à avaliação.
        $filme->setIdFilme($dadosAvaliacao["Filme_id"]);

        // Monta o objeto da avaliação.
        $avaliacao = new Avaliacao(
            $usuario,
            $filme,
            $dadosAvaliacao["nota"],
            $dadosAvaliacao["comentario"],
            $dadosAvaliacao["data_criacao"],
            $idAvaliacao
        );

        $resultado = $this->avaliacao_service
            ->deleteAvaliacao($avaliacao);

        if ($resultado) {
            exit(json_encode([
                "sucesso" => true,
                "mensagem" => "Avaliação excluída com sucesso."
            ]));
        }

        exit(json_encode([
            "sucesso" => false,
            "mensagem" => "Não foi possível excluir a avaliação."
        ]));
    }
}

$controller = new deletarAvaliacao();
$controller->deletar();

?>
