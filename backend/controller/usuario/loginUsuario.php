
<?php

    require_once __DIR__ . "/../../model/Usuario.php";
    require_once __DIR__ . "/../../service/Usuario_Service.php";
    require_once __DIR__ . "/../../util/ConvertToObject.php";

    class loginUsuario
    {
        private Usuario_Service $usuario_service;
        private ConvertToObject_Util $conversor;

        public function __construct()
        {
            $this->usuario_service = new Usuario_Service();
            $this->conversor = new ConvertToObject_Util();
        }

        public function login()
        {
            
            if ($_SERVER["REQUEST_METHOD"] !== "POST") {
                exit("Método de requisição inválido.");
            }


            $email = $_POST["email"] ?? null;
            $senha = $_POST["password"] ?? null;

        
            $usuario = $this->conversor->convertToUsuario(
                null,
                null,
                $email,
                $senha
            );

        
            $resultado = $this->usuario_service->loginUsuario($usuario);

        
            if ($resultado !== false) {
                session_start();

                $_SESSION["idUsuario"] = $resultado["idUsuario"];
                $_SESSION["nomeUsuario"] = $resultado["nome"];

                header("Location: ../../../public/pages/home.php");
                exit;
            }

            echo "Email ou senha incorretos.";
        }
    }


    $controller = new loginUsuario();
    $controller->login();

?>
