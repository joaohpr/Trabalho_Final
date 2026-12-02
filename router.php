<?php

$uri = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);

$prefixo = "/backend/controller/";

if (str_starts_with($uri, $prefixo)) {

    $arquivo = realpath(__DIR__ . $uri);
    $controller = realpath(__DIR__ . "/backend/controller");

    if (
        $arquivo &&
        $controller &&
        str_starts_with($arquivo, $controller . DIRECTORY_SEPARATOR) &&
        is_file($arquivo) &&
        pathinfo($arquivo, PATHINFO_EXTENSION) === "php"
    ) {
        require $arquivo;
        return true;
    }

    http_response_code(404);
    exit("Controller não encontrada.");
}

return false;
