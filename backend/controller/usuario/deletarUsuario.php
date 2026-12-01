
<?php

session_start();

header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../service/Usuario_Service.php";

function responder($sucesso, $mensagem, $status = 200)
{
    http_response_code($status);

    echo json_encode([
        "sucesso" => $sucesso,
        "mensagem" => $mensagem
    ], JSON_UNESCAPED_UNICODE);

    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder(false, "Método de requisição inválido.", 405);
}

if (!isset($_SESSION["usuario"])) {
    responder(false, "Usuário não autenticado.", 401);
}

$email = $_SESSION["usuario"]["email"] ?? null;
$idUsuario = $_SESSION["usuario"]["idUsuario"] ?? null;
$senha = $_POST["senha"] ?? "";

if (!$email || !$idUsuario || $senha === "") {
    responder(false, "Informe sua senha para excluir a conta.", 400);
}

try {
    $usuarioService = new Usuario_Service();

    $dadosUsuario = $usuarioService->readUsuarioPorEmail($email);

    if (
        !$dadosUsuario ||
        $dadosUsuario["idUsuario"] != $idUsuario
    ) {
        responder(false, "Usuário não encontrado.", 404);
    }

    if (!password_verify($senha, $dadosUsuario["senha"])) {
        responder(false, "Senha incorreta.", 401);
    }

    $usuario = new Usuario(
        $idUsuario,
        $dadosUsuario["nome"],
        $dadosUsuario["email"],
        $dadosUsuario["senha"]
    );

    $resultado = $usuarioService->deleteUsuario($usuario);

    if (!$resultado) {
        responder(false, "Não foi possível excluir sua conta.", 500);
    }

    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $parametros = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $parametros["path"],
            $parametros["domain"],
            $parametros["secure"],
            $parametros["httponly"]
        );
    }

    session_destroy();

    responder(true, "Conta excluída com sucesso!");

} catch (Throwable $erro) {
    error_log("Erro ao excluir usuário: " . $erro->getMessage());

    responder(
        false,
        "Ocorreu um erro ao excluir sua conta.",
        500
    );
}

?>
