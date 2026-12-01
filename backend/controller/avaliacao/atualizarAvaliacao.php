
<?php

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../../model/Avaliacao.php";
require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../model/Filme.php";
require_once __DIR__ . "/../../service/Avaliacao_Service.php";

class atualizarAvaliacao
{
    private Avaliacao_Service $avaliacao_service;

    public function __construct()
    {
        $this->avaliacao_service = new Avaliacao_Service();
    }

    private function responder($sucesso, $mensagem, $status = 200)
    {
        http_response_code($status);

        echo json_encode([
            "sucesso" => $sucesso,
            "mensagem" => $mensagem
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    public function atualizar()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->responder(false, "Método de requisição inválido.", 405);
        }

        if (!isset($_SESSION["usuario"]["idUsuario"])) {
            $this->responder(false, "Usuário não autenticado.", 401);
        }

        $idUsuario = filter_var(
            $_SESSION["usuario"]["idUsuario"],
            FILTER_VALIDATE_INT
        );

        if ($idUsuario === false || $idUsuario <= 0) {
            $this->responder(false, "Sessão de usuário inválida.", 401);
        }

        $idAvaliacao = filter_var(
            $_POST["idAvaliacao"] ?? null,
            FILTER_VALIDATE_INT
        );

        $nota = $_POST["nota"] ?? null;
        $comentario = trim($_POST["comentario"] ?? "");

        if ($idAvaliacao === false || $idAvaliacao === null || $idAvaliacao <= 0) {
            $this->responder(false, "ID da avaliação inválido.", 400);
        }

        if (!is_numeric($nota) || $nota < 0 || $nota > 10) {
            $this->responder(false, "A nota deve estar entre 0 e 10.", 400);
        }

        if ($comentario === "") {
            $comentario = null;
        }

        try {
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
                $this->responder(false, "Avaliação não encontrada.", 404);
            }

            if ((int) $dadosAvaliacao["Usuario_id"] !== $idUsuario) {
                $this->responder(
                    false,
                    "Você não pode alterar esta avaliação.",
                    403
                );
            }

            $filme->setIdFilme((int) $dadosAvaliacao["Filme_id"]);

            $avaliacao = new Avaliacao(
                $usuario,
                $filme,
                $nota,
                $comentario,
                $dadosAvaliacao["data_criacao"],
                $idAvaliacao
            );

            $resultado = $this->avaliacao_service
                ->updateAvaliacao($avaliacao);

            if ($resultado) {
                $this->responder(true, "Avaliação atualizada com sucesso.");
            }

            $this->responder(
                false,
                "Não foi possível atualizar a avaliação.",
                400
            );

        } catch (Throwable $erro) {
            error_log("Erro ao atualizar avaliação: " . $erro->getMessage());

            $this->responder(
                false,
                "Erro interno ao atualizar a avaliação.",
                500
            );
        }
    }
}

$controller = new atualizarAvaliacao();
$controller->atualizar();

?>
