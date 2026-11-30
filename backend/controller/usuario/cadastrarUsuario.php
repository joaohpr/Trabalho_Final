
<?php

require_once __DIR__ . "/../../model/Usuario.php";
require_once __DIR__ . "/../../service/Usuario_Service.php";
require_once __DIR__ . "/../../util/ConvertToObject.php";

class cadastrarUsuario
{
    private Usuario_Service $usuario_service;
    private ConvertToObject_Util $conversor;

    public function __construct()
    {
        $this->usuario_service = new Usuario_Service();
        $this->conversor = new ConvertToObject_Util();
    }

    public function cadastrar()
    {
        
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            exit("Método de requisição inválido.");
        }

        
        $nome = $_POST["username"] ?? null;
        $email = $_POST["email"] ?? null;
        $senha = $_POST["password"] ?? null;
        $confirmarSenha = $_POST["confirm-password"] ?? null;

        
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

        
        if ($resultado) {

            
            $usuarioEncontrado = $this->usuario_service
                ->buscarUsuarioPorEmail($email);

            if ($usuarioEncontrado === null) {
                exit("Cadastro realizado, mas não foi possível iniciar a sessão.");
            }

            
            session_start();

            $_SESSION["idUsuario"] = $usuarioEncontrado["idUsuario"];
            $_SESSION["nomeUsuario"] = $usuarioEncontrado["nome"];

            
            header("Location: ../../../public/pages/home.php");
            exit;
        }

        echo "Não foi possível realizar o cadastro.";
    }
}


$controller = new cadastrarUsuario();
$controller->cadastrar();

?>
