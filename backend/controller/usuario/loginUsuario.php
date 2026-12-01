
<?php

session_start();

require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../service/Usuario_Service.php";
require_once __DIR__ . "/../../util/ConvertToObject_Util.php";

class loginUsuario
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

    public function login()
    {
        header("Content-Type: application/json; charset=utf-8");

        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            $this->responder(
                false,
                "Método de requisição inválido.",
                405
            );
        }

        $email = trim($_POST["emailUser"] ?? "");
        $senha = $_POST["password"] ?? "";

        if ($email === "" || $senha === "") {
            $this->responder(
                false,
                "Preencha todos os campos.",
                400
            );
        }

        try {
            $usuario = $this->conversor->convertToUsuario(
                null,
                null,
                $email,
                $senha
            );

            $resultado = $this->usuario_service->loginUsuario($usuario);

            if ($resultado === false || $resultado === null) {
                $this->responder(
                    false,
                    "E-mail ou senha incorretos.",
                    401
                );
            }

            session_regenerate_id(true);

            $_SESSION["usuario"] = [
                "idUsuario" => $resultado["idUsuario"],
                "nome" => $resultado["nome"],
                "email" => $resultado["email"]
            ];

            $this->responder(
                true,
                "Login realizado com sucesso!"
            );

        } catch (Throwable $erro) {
            error_log("Erro ao realizar login: " . $erro->getMessage());

            $this->responder(
                false,
                "Ocorreu um erro ao realizar o login.",
                500
            );
        }
    }
}

$controller = new loginUsuario();
$controller->login();

?>
