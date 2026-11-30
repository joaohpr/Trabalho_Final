
<?php

session_start();

require_once __DIR__ . "/../model/Usuario.php";
require_once __DIR__ . "/../service/Usuario_Service.php";

// Verifica se a requisição é POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../../public/pages/home.php");
    exit;
}

// Verifica se o usuário está autenticado
if (!isset($_SESSION['usuario'])) {
    header("Location: ../../../public/pages/home.php");
    exit;
}

// Recupera os dados da sessão
$usuarioSessao = $_SESSION['usuario'];

$email = $usuarioSessao['email'] ?? null;
$idUsuario = $usuarioSessao['idUsuario'] ?? null;

// Verifica os dados de identificação
if (!$email || !$idUsuario) {
    $_SESSION['mensagemPerfil'] = "Não foi possível identificar o usuário.";
    header("Location: ../../../public/pages/home.php");
    exit;
}

// Recupera os dados enviados pelo formulário
$nome = trim($_POST['nome'] ?? '');

$senhaAtual = $_POST['senhaAtual'] ?? '';
$novaSenha = $_POST['novaSenha'] ?? '';
$confirmarSenha = $_POST['confirmarSenha'] ?? '';

// Valida o nome
if ($nome === "" || strlen($nome) > 100) {
    $_SESSION['mensagemPerfil'] = "Nome inválido.";
    header("Location: ../../../public/pages/home.php");
    exit;
}

// Inicializa o serviço
$usuarioService = new Usuario_Service();

// Busca o usuário no banco
$dadosUsuario = $usuarioService->readUsuarioPorEmail($email);

if (!$dadosUsuario || $dadosUsuario['idUsuario'] != $idUsuario) {
    $_SESSION['mensagemPerfil'] = "Usuário não encontrado.";
    header("Location: ../../../public/pages/home.php");
    exit;
}

// Verifica se o usuário deseja alterar a senha
$alterarSenha = (
    $senhaAtual !== "" ||
    $novaSenha !== "" ||
    $confirmarSenha !== ""
);

// Por padrão, mantém a senha atual
$senhaParaSalvar = $dadosUsuario['senha'];

// Quando houver alteração de senha
if ($alterarSenha) {

    // Todos os campos precisam estar preenchidos
    if (
        $senhaAtual === "" ||
        $novaSenha === "" ||
        $confirmarSenha === ""
    ) {
        $_SESSION['mensagemPerfil'] = "Preencha todos os campos de senha.";
        header("Location: ../../../public/pages/home.php");
        exit;
    }

    // Confere a senha atual
    if (!password_verify($senhaAtual, $dadosUsuario['senha'])) {
        $_SESSION['mensagemPerfil'] = "Senha atual incorreta.";
        header("Location: ../../../public/pages/home.php");
        exit;
    }

    // Valida o tamanho da nova senha
    if (strlen($novaSenha) < 8) {
        $_SESSION['mensagemPerfil'] = "A nova senha deve ter pelo menos 8 caracteres.";
        header("Location: ../../../public/pages/home.php");
        exit;
    }

    // Confere a confirmação
    if ($novaSenha !== $confirmarSenha) {
        $_SESSION['mensagemPerfil'] = "As novas senhas não coincidem.";
        header("Location: ../../../public/pages/home.php");
        exit;
    }

    // Impede reutilizar a senha atual
    if ($novaSenha === $senhaAtual) {
        $_SESSION['mensagemPerfil'] = "A nova senha deve ser diferente da atual.";
        header("Location: ../../../public/pages/home.php");
        exit;
    }

    $senhaParaSalvar = $novaSenha;
}

// Cria o objeto Usuario
$usuario = new Usuario(
    $idUsuario,
    $nome,
    $email,
    $senhaParaSalvar
);

// Atualiza os dados
$resultado = $usuarioService->atualizarUsuario(
    $usuario,
    $alterarSenha
);

// Verifica o resultado
if ($resultado) {

    // Atualiza os dados mantidos na sessão
    $_SESSION['usuario']['nome'] = $nome;

    $_SESSION['mensagemPerfil'] = "Dados atualizados com sucesso.";

} else {

    $_SESSION['mensagemPerfil'] = "Não foi possível atualizar os dados.";
}

// Retorna ao sistema
header("Location: ../../../public/pages/home.php");
exit;
