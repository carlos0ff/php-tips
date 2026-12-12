<?php

namespace Source\App;

/**
 * Controller das páginas públicas do site
 */
class Web
{
    /**
     * Página inicial do site
     */
    public function home(array $data): void
    {
        // echo "<h1>Olá, Mundo!</h1>";
        var_dump($_SERVER);
    }

    public function blog(array $data): void
    {
        echo "<h1>Blog</h1>";
        var_dump($_SERVER);
    }

    public function post(array $data): void
    {
        echo "<h1>Post</h1>";
        var_dump($data);
    }

    public function category(array $data): void
    {
        echo "<h1>Categoria</h1>";
        var_dump($data);
    }

    public function contact(array $data): void
    {
        echo "<h1>Contato</h1>";
        var_dump($data);

        $url = URL_BASE;
        require __DIR__."/../../Views/contatc.php";
    }

    public function support(array $data): void
    {
        echo "<h1>Suporte</h1>";
        var_dump($data);
    }

    public function error(array $data): void
    {
        http_response_code((int)$data["errcode"]);
        echo "<h1>Erro {$data["errcode"]}</h1>";
    }
}
