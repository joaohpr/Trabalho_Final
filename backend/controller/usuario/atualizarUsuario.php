
<?php

session_start();

require_once __DIR__ . "/../../service/Usuario_Service.php";
require_once __DIR__ . "/../../model/Usuario.php";

header("Content-Type: application/json; charset=UTF-8");

// ==================================================
// RESPOSTA JSON
// ==================================================

function responder($sucesso, $mensagem, $dados = [], $status = 200)
{
    http_response_code($status);

    echo json_encode(
        array_merge([
            "sucesso" => $sucesso,
            "mensagem" => $mensagem
        ], $dados),
        JSON_UNESCAPED_UNICODE
    );

    exit;
}

// ==================================================
// VERIFICAR REQUISIÇÃO
// ==================================================

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    responder(false, "Método não permitido.", [], 405);
}

if (!isset($_SESSION["usuario"])) {
    responder(false, "Usuário não autenticado.", [], 401);
}

// ==================================================
// DADOS DA SESSÃO
// ==================================================

$email = $_SESSION["usuario"]["email"] ?? null;
$idUsuario = $_SESSION["usuario"]["idUsuario"] ?? null;

if (!$email || !$idUsuario) {
    responder(false, "Dados da sessão inválidos.", [], 401);
}

// ==================================================
// IDENTIFICAR OPERAÇÃO
// ==================================================

$acao = $_POST["acao"] ?? "";

if (!in_array($acao, ["atualizarNome", "atualizarSenha"], true)) {
    responder(false, "Operação inválida.", [], 400);
}

try {

    // ==================================================
    // BUSCAR USUÁRIO
    // ==================================================

    $usuarioService = new Usuario_Service();

    $dadosUsuario = $usuarioService->readUsuarioPorEmail($email);

    if (!$dadosUsuario || $dadosUsuario["idUsuario"] != $idUsuario) {
        responder(false, "Usuário não encontrado.", [], 404);
    }

    $nome = $dadosUsuario["nome"];
    $senha = $dadosUsuario["senha"];

    $alterarSenha = false;

    // ==================================================
    // ATUALIZAR NOME
    // ==================================================

    if ($acao === "atualizarNome") {

        $novoNome = trim($_POST["nome"] ?? "");

        // Conta os caracteres sem depender da extensão mbstring
        preg_match_all('/./us', $novoNome, $caracteres);

        if ($novoNome === "" || count($caracteres[0]) > 100) {
            responder(false, "Informe um nome válido.", [], 400);
        }

        if ($novoNome === $nome) {
            responder(false, "O nome informado é igual ao atual.");
        }

        $nome = $novoNome;
    }

    // ==================================================
    // ATUALIZAR SENHA
    // ==================================================

    if ($acao === "atualizarSenha") {

        $senhaAtual = $_POST["senhaAtual"] ?? "";
        $novaSenha = $_POST["novaSenha"] ?? "";
        $confirmarSenha = $_POST["confirmarSenha"] ?? "";

        if (
            $senhaAtual === "" ||
            $novaSenha === "" ||
            $confirmarSenha === ""
        ) {
            responder(false, "Preencha todos os campos.", [], 400);
        }

        if (!password_verify($senhaAtual, $senha)) {
            responder(false, "A senha atual está incorreta.", [], 400);
        }

        if (strlen($novaSenha) < 8) {
            responder(
                false,
                "A nova senha deve ter pelo menos 8 caracteres.",
                [],
                400
            );
        }

        if ($novaSenha !== $confirmarSenha) {
            responder(false, "As senhas não coincidem.", [], 400);
        }

        if (password_verify($novaSenha, $senha)) {
            responder(false, "A nova senha deve ser diferente da atual.");
        }

        $senha = $novaSenha;
        $alterarSenha = true;
    }

    // ==================================================
    // ATUALIZAR NO BANCO
    // ==================================================

    $usuario = new Usuario(
        $idUsuario,
        $nome,
        $email,
        $senha
    );

    $resultado = $usuarioService->atualizarUsuario(
        $usuario,
        $alterarSenha
    );

    if (!$resultado) {
        responder(false, "Não foi possível atualizar os dados.", [], 500);
    }

    // ==================================================
    // ATUALIZAR SESSÃO
    // ==================================================

    $_SESSION["usuario"]["nome"] = $nome;

    // ==================================================
    // RESPOSTA
    // ==================================================

    if ($acao === "atualizarNome") {
        responder(true, "Nome atualizado com sucesso.", [
            "nome" => $nome
        ]);
    }

    responder(true, "Senha alterada com sucesso.");

} catch (Throwable $erro) {

    error_log("Erro ao atualizar usuário: " . $erro->getMessage());

    responder(
        false,
        "Erro interno ao atualizar os dados.",
        [],
        500
    );
}

?>
