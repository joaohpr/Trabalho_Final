
<?php

// Importa a classe Usuario para permitir a utilização de seus objetos.
require_once __DIR__ . "/../model/Usuario.php";

// Classe responsável por realizar as operações de acesso
// e manipulação dos dados dos usuários no banco de dados.
class Usuario_Repository
{
    // Armazena a conexão com o banco de dados.
    private $conexao;

    // Recebe a conexão com o banco de dados e a armazena no atributo da classe.
    public function __construct($conexao)
    {
        $this->conexao = $conexao;
    }

    // Cadastra um usuário utilizando um objeto Usuario.
    public function insertUsuario(Usuario $usuario)
    {
        $sql = "INSERT INTO Usuario (nome, email, senha)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($this->conexao, $sql);

        $nome = $usuario->getNome();
        $email = $usuario->getEmail();
        $senha = $usuario->getSenha();

        mysqli_stmt_bind_param($stmt, "sss", $nome, $email, $senha);

        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_affected_rows($stmt);

        mysqli_stmt_close($stmt);

        return $resultado > 0;
    }

    // Exclui um usuário utilizando seu ID.
    public function deleteUsuario($idUsuario)
    {
        $sql = "DELETE FROM Usuario
                WHERE id = ?";

        $stmt = mysqli_prepare($this->conexao, $sql);

        mysqli_stmt_bind_param($stmt, "i", $idUsuario);

        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_affected_rows($stmt);

        mysqli_stmt_close($stmt);

        return $resultado > 0;
    }

    // Atualiza os dados de um usuário utilizando um objeto Usuario.
    public function updateUsuario(Usuario $usuario)
    {
        $sql = "UPDATE Usuario
                SET nome = ?, email = ?, senha = ?
                WHERE id = ?";

        $stmt = mysqli_prepare($this->conexao, $sql);

        $nome = $usuario->getNome();
        $email = $usuario->getEmail();
        $senha = $usuario->getSenha();
        $idUsuario = $usuario->getIdUsuario();

        mysqli_stmt_bind_param(
            $stmt,
            "sssi",
            $nome,
            $email,
            $senha,
            $idUsuario
        );

        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_affected_rows($stmt);

        mysqli_stmt_close($stmt);

        return $resultado > 0;
    }

    // Busca um usuário pelo seu email.
    public function findUsuarioByEmail($email)
    {
        $sql = "SELECT
                    id AS idUsuario,
                    nome,
                    email,
                    senha
                FROM Usuario
                WHERE email = ?";

        $stmt = mysqli_prepare($this->conexao, $sql);

        mysqli_stmt_bind_param($stmt, "s", $email);

        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);

        $usuario = mysqli_fetch_assoc($resultado);

        mysqli_stmt_close($stmt);

        return $usuario ?: null;
    }

    // Busca um usuário pelo seu nome.
    public function findUsuarioByNome($nome)
    {
        $sql = "SELECT
                    id AS idUsuario,
                    nome,
                    email,
                    senha
                FROM Usuario
                WHERE nome = ?";

        $stmt = mysqli_prepare($this->conexao, $sql);

        mysqli_stmt_bind_param($stmt, "s", $nome);

        mysqli_stmt_execute($stmt);

        $resultado = mysqli_stmt_get_result($stmt);

        $usuario = mysqli_fetch_assoc($resultado);

        mysqli_stmt_close($stmt);

        return $usuario ?: null;
    }
}
