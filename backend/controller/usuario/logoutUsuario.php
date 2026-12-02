<?php

session_start();

header("Content-Type: application/json; charset=utf-8");

class logoutUsuario
{
    public function logout()
    {
        try {
            // Remove os dados armazenados na sessão.
            $_SESSION = [];

            // Remove o cookie de sessão do navegador.
            if (ini_get("session.use_cookies")) {
                $parametros = session_get_cookie_params();

                setcookie(
                    session_name(),
                    "",
                    [
                        "expires" => time() - 42000,
                        "path" => $parametros["path"],
                        "domain" => $parametros["domain"],
                        "secure" => $parametros["secure"],
                        "httponly" => $parametros["httponly"],
                        "samesite" => "Lax"
                    ]
                );
            }

            // Destrói a sessão no servidor.
            session_destroy();

            http_response_code(200);

            echo json_encode([
                "sucesso" => true,
                "mensagem" => "Logout realizado com sucesso."
            ]);

        } catch (Throwable $erro) {
            error_log("Erro ao encerrar sessão: " . $erro->getMessage());

            http_response_code(500);

            echo json_encode([
                "sucesso" => false,
                "mensagem" => "Não foi possível encerrar a sessão."
            ]);
        }
    }
}

$controller = new logoutUsuario();
$controller->logout();

?>