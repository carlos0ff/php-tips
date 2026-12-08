<?php

/**
 * Carrega as variáveis do arquivo .env (na raiz do projeto)
 */
$envFile = dirname(__DIR__) . "/.env";

if (!is_readable($envFile)) {
    throw new RuntimeException("Arquivo .env não encontrado. Copie o .env.example para .env e preencha os dados.");
}

foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $line = trim($line);

    if ($line === "" || str_starts_with($line, "#") || !str_contains($line, "=")) {
        continue;
    }

    [$key, $value] = array_map("trim", explode("=", $line, 2));
    $_ENV[$key] = trim($value, "\"'");
}

/**
 * Configurações do servidor SMTP
 */
define("MAIL", [
    "host" => $_ENV["MAIL_HOST"] ?? "",
    "port" => $_ENV["MAIL_PORT"] ?? "587",
    "user" => $_ENV["MAIL_USER"] ?? "",
    "passwd" => $_ENV["MAIL_PASSWD"] ?? "",
    "from_name" => $_ENV["MAIL_FROM_NAME"] ?? "",
    "from_email" => $_ENV["MAIL_FROM_EMAIL"] ?? ""
]);
