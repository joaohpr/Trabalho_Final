
<?php

session_start();

require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../service/Usuario_Service.php";
require_once __DIR__ . "/../../util/ConvertToObject_Util.php";

class cadastrarUsuario
{
    private Usuario_Service $usuario_service;
    private ConvertToObject_Util $conversor;

    public function __construct()
    {
        $this->usuario_service = new Usuario_Service();
        $this->conversor = new ConvertToObject_Util();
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

    public function cadastrar()
    {
        header("Content-Type: application/json; charset=utf-8");

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->responder(
                false,
                "Método de requisição inválido.",
                405
            );
        }

        $nome = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $senha = $_POST["password"] ?? "";
        $confirmarSenha = $_POST["confirm-password"] ?? "";

        if (
            $nome === "" ||
            $email === "" ||
            $senha === "" ||
            $confirmarSenha === ""
        ) {
            $this->responder(
                false,
                "Preencha todos os campos.",
                400
            );
        }

        if ($senha !== $confirmarSenha) {
            $this->responder(
                false,
                "As senhas não são iguais.",
                400
            );
        }

        try {
            $usuario = $this->conversor->convertToUsuario(
                null,
                $nome,
                $email,
                $senha
            );

            $resultado = $this->usuario_service->cadastrarUsuario(
                $usuario,
                $confirmarSenha
            );

            if (!$resultado) {
                $this->responder(
                    false,
                    "Não foi possível realizar o cadastro. Verifique os dados informados.",
                    400
                );
            }

            $usuarioEncontrado = $this->usuario_service
                ->buscarUsuarioPorEmail($email);

            if (!$usuarioEncontrado) {
                $this->responder(
                    false,
                    "Cadastro realizado, mas não foi possível recuperar os dados do usuário.",
                    500
                );
            }

            session_regenerate_id(true);

            $_SESSION["usuario"] = [
                "idUsuario" => $usuarioEncontrado["idUsuario"],
                "nome" => $usuarioEncontrado["nome"],
                "email" => $usuarioEncontrado["email"]
            ];

            $this->responder(
                true,
                "Cadastro realizado com sucesso!"
            );

        } catch (Throwable $erro) {
            error_log("Erro ao cadastrar usuário: " . $erro->getMessage());

            $this->responder(
                false,
                "Ocorreu um erro ao realizar o cadastro.",
                500
            );
        }
    }
}

$controller = new cadastrarUsuario();
$controller->cadastrar();

?>
