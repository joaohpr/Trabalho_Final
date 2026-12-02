
<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        "lifetime" => 0,
        "path" => "/",
        "domain" => "",
        "secure" => !empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);

    session_start();
}

require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../service/Usuario_Service.php";
require_once __DIR__ . "/../../util/ConvertToObject_Util.php";

header("Content-Type: application/json; charset=utf-8");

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

            if (
                !isset($resultado["idUsuario"]) ||
                !is_numeric($resultado["idUsuario"]) ||
                (int) $resultado["idUsuario"] <= 0
            ) {
                throw new RuntimeException(
                    "O login não retornou um ID de usuário válido."
                );
            }

            session_regenerate_id(true);

            $_SESSION["usuario"] = [
                "idUsuario" => (int) $resultado["idUsuario"],
                "nome" => $resultado["nome"],
                "email" => $resultado["email"]
            ];

            session_write_close();

            $this->responder(
                true,
                "Login realizado com sucesso!"
            );

        } catch (Throwable $erro) {
            error_log(
                "Erro ao realizar login: " . $erro->getMessage()
            );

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
