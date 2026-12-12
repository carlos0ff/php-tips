<?php

namespace Source\App;

/**
 * Controller da área administrativa
 */
class Admin
{
    /**
     * Página inicial do painel administrativo
     */
    public function home(array $data): void
    {
        echo "<h1>Admin</h1>";
        var_dump($data);
    }
}
