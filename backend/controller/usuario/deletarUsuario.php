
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

// Recupera a senha enviada pelo formulário
$senha = $_POST['senha'] ?? '';

// Verifica os dados necessários
if (!$email || !$idUsuario || $senha === "") {
    $_SESSION['mensagemPerfil'] = "Dados inválidos para excluir a conta.";
    header("Location: ../../../public/pages/home.php");
    exit;
}

// Inicializa o serviço
$usuarioService = new Usuario_Service();

// Busca o usuário no banco
$dadosUsuario = $usuarioService->readUsuarioPorEmail($email);

// Verifica se o usuário existe
if (!$dadosUsuario || $dadosUsuario['idUsuario'] != $idUsuario) {
    $_SESSION['mensagemPerfil'] = "Usuário não encontrado.";
    header("Location: ../../../public/pages/home.php");
    exit;
}

// Confere a senha
if (!password_verify($senha, $dadosUsuario['senha'])) {
    $_SESSION['mensagemPerfil'] = "Senha incorreta.";
    header("Location: ../../../public/pages/home.php");
    exit;
}

// Cria o objeto Usuario
$usuario = new Usuario(
    $idUsuario,
    $dadosUsuario['nome'],
    $dadosUsuario['email'],
    $dadosUsuario['senha']
);

// Executa a exclusão
$resultado = $usuarioService->deleteUsuario($usuario);

if ($resultado) {

    // Encerra a sessão do usuário
    $_SESSION = [];

    session_destroy();

    // Redireciona após a exclusão
    header("Location: ../../../public/pages/home.php");
    exit;

} else {

    $_SESSION['mensagemPerfil'] = "Não foi possível excluir a conta.";
    header("Location: ../../../public/pages/home.php");
    exit;
}
