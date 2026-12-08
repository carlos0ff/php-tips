<?php

/**
 * O autoload do Composer já carrega o source/Config.php (ver "files" no composer.json)
 */
require __DIR__ . "/vendor/autoload.php";

use CoffeeCode\Router\Router;

$router = new Router(ROOT);

/**
 * Controllers
 */
$router->namespace("Source\App");
$router->group(null);

/**
 * Rota de teste de debugging
 */
$router->get("/debug", function ($data) {
    echo "<h1>Debug</h1>";
    echo "<pre>";
    var_dump($data);
    echo "</pre>";
});

/**
 * Erros
 */
$router->group("ops");
$router->get("/{errcode}", "WebController:error", "web.error");

/**
 * Executa a rota e, se não encontrar, redireciona para a página de erro
 */
$router->dispatch();

if ($router->error()) {
    $router->redirect("web.error", ["errcode" => $router->error()]);
}
