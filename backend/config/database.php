<?php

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