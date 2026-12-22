<?php

namespace Source\Models;

use CoffeeCode\DataLayer\DataLayer;

/**
 * Model da tabela posts
 */
class Post extends DataLayer
{
    /**
     * Tabela posts; user_id, title, slug e content são obrigatórios (NOT NULL sem valor padrão)
     */
    public function __construct()
    {
        parent::__construct("posts", ["user_id", "title", "slug", "content"]);
    }

}
