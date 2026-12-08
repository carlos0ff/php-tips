<?php

namespace Source\App;

/**
 * Controller das páginas públicas do site
 */
class WebController
{
    /**
     * Página inicial
     */
    public function home(): void
    {
        echo "<h1>Home</h1>";
        echo "<p>Bem-vindo ao exemplo de MVC com CoffeeCode Router.</p>";
    }

    /**
     * Página de contato
     */
    public function contact(): void
    {
        echo "<h1>Contato</h1>";
    }

    /**
     * Página de um artigo do blog
     * @param array $data parâmetros da rota (ex.: postName)
     */
    public function blog(array $data): void
    {
        $post = htmlspecialchars($data["postName"]);
        echo "<h1>Blog</h1>";
        echo "<p>Artigo: {$post}</p>";
    }

    /**
     * Página de erro
     * @param array $data parâmetros da rota (ex.: errcode)
     */
    public function error(array $data): void
    {
        $code = (int)$data["errcode"];
        http_response_code($code);
        echo "<h1>Erro {$code}</h1>";
    }
}
