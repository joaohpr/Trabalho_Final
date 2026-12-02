
<?php

// Carrega as configurações do arquivo .env.
$caminhoEnv = __DIR__ . "/.env";

if (file_exists($caminhoEnv)) {
    $configuracoes = parse_ini_file($caminhoEnv, false, INI_SCANNER_RAW);

    if ($configuracoes !== false) {
        foreach ($configuracoes as $chave => $valor) {
            $_ENV[$chave] = $valor;
        }
    }
}

// Configurações do banco de dados.
$host = "127.0.0.1";
$dbname = "Trabalho_Final";
$user = "root";
$password = "";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conexao = mysqli_connect(
    $host,
    $user,
    $password,
    $dbname,
    3306
);

mysqli_set_charset($conexao, "utf8mb4");
