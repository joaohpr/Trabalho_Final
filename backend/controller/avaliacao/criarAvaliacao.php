
<?php

header("Content-Type: application/json; charset=utf-8");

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

    private function responder($sucesso, $mensagem, $status = 200)
    {
        http_response_code($status);

        echo json_encode([
            "sucesso" => $sucesso,
            "mensagem" => $mensagem
        ], JSON_UNESCAPED_UNICODE);

        exit;
    }

    public function criar()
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

        $idFilme = filter_var(
            $_POST["idFilme"] ?? null,
            FILTER_VALIDATE_INT
        );

        $nota = $_POST["nota"] ?? null;
        $comentario = trim($_POST["comentario"] ?? "");

        if ($idUsuario === false || $idUsuario <= 0) {
            $this->responder(false, "Sessão de usuário inválida.", 401);
        }

        if ($idFilme === false || $idFilme <= 0) {
            $this->responder(false, "ID do filme inválido.", 400);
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
            $filme->setIdFilme($idFilme);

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
                $this->responder(true, "Avaliação cadastrada com sucesso.");
            }

            $this->responder(
                false,
                "Não foi possível cadastrar a avaliação.",
                400
            );

        } catch (Throwable $erro) {
            error_log("Erro ao cadastrar avaliação: " . $erro->getMessage());

            $this->responder(
                false,
                "Erro interno ao cadastrar a avaliação.",
                500
            );
        }
    }
}

$controller = new criarAvaliacao();
$controller->criar();

?>
