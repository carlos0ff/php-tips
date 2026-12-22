# PHP Tips #005 — Blog Pagination

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-Dependency_Manager-885630?style=for-the-badge&logo=composer&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Paginator](https://img.shields.io/badge/CoffeeCode-Paginator_2.0-6D4C41?style=for-the-badge)
![UpInside](https://img.shields.io/badge/UpInside-PHP_Tips-orange?style=for-the-badge)

> **Em desenvolvimento:** por enquanto o projeto tem a estrutura inicial e o banco de dados modelado, com dados de exemplo.

## Sobre o projeto

Projeto desenvolvido durante os estudos da série **PHP Tips**, da **UpInside Treinamentos**, com foco na listagem de artigos de um blog com paginação, usando o **CoffeeCode Paginator** para montar as páginas e o **CoffeeCode DataLayer** para buscar os posts no banco.

## Videoaula

**PHP TIPS #005 — Gerando blog com paginação de resultados**

[![PHP Tips #005](https://img.youtube.com/vi/2Ei8cQyp1hY/maxresdefault.jpg)](https://www.youtube.com/watch?v=2Ei8cQyp1hY&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

[![YouTube](https://img.shields.io/badge/YouTube-Assistir_videoaula-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/watch?v=2Ei8cQyp1hY&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

## Conteúdo estudado

- Instalação do CoffeeCode Paginator e do DataLayer com Composer.
- Configuração da conexão PDO com a constante `DATA_LAYER_CONFIG`.
- Cálculo de limite e offset para cada página.
- Consulta paginada dos posts com o DataLayer.
- Renderização dos links de navegação entre as páginas.

## Tecnologias utilizadas

- PHP 8.4
- Composer
- CoffeeCode Paginator 2.0
- CoffeeCode DataLayer 2.0
- MySQL
- Git
- GitHub

## Estrutura do projeto

```text
blog-pagination/
├── database/
│   ├── schema.sql           # Criação das tabelas
│   └── seed.sql             # Dados de exemplo (60 posts publicados)
├── source/
│   └── Config.php           # Constante DATA_LAYER_CONFIG com a conexão
├── vendor/
└── composer.json
```

## Banco de dados

O schema segue as convenções do CoffeeCode DataLayer: chave primária `id` e colunas `created_at` / `updated_at`, que o DataLayer preenche sozinho.

```text
users ─┬─< posts >── categories (parent_id → subcategorias)
       │     │
       │     ├──< post_tag >── tags
       │     ├──< post_likes
       │     ├──< post_views
       │     └──< comments (parent_id → respostas)
       │              └──< comment_likes
       └── autor de posts, comentários, curtidas e visualizações
```

| Tabela | Para que serve |
|---|---|
| `users` | Autores e leitores (`role`: reader, author, admin). |
| `categories` | Uma categoria por post, com subcategorias via `parent_id`. |
| `posts` | Artigos. `status` (draft, published, archived) e `published_at` controlam o que aparece no site. |
| `tags` / `post_tag` | Relação N:N entre posts e tags. |
| `comments` | Comentários com moderação (`status`) e respostas (`parent_id`). Aceita visitante sem conta (`author_name`). |
| `comment_likes` | Curtidas em comentários, uma por usuário. |
| `post_likes` | Curtidas em posts, uma por usuário. |
| `post_views` | Cada visualização, com IP, user agent e origem, para estatísticas por período. |

Decisões do modelo:

- **Contadores em cache:** `posts.views`, `posts.likes`, `posts.comments_count` e `comments.likes` guardam os totais, para a listagem paginada não fazer um `COUNT()` por post.
- **Índice da listagem:** `idx_posts_listing (status, published_at)` atende a consulta paginada sem ordenar em memória.
- **Chaves compostas nas tabelas pivô:** `post_tag`, `post_likes` e `comment_likes` não aceitam registro duplicado.
- **Exclusões:** apagar um post apaga em cascata as tags, comentários, curtidas e visualizações dele. Um autor com posts não pode ser apagado. Apagar uma categoria deixa os posts sem categoria.
- **IPs** gravados em `VARBINARY(16)` com `INET6_ATON()`, o que serve para IPv4 e IPv6.

Consulta paginada (6 posts por página):

```sql
SELECT id, title, subtitle, published_at, views, likes, comments_count
FROM posts
WHERE status = 'published' AND published_at <= NOW()
ORDER BY published_at DESC
LIMIT 6 OFFSET 0;
```

## Instalação e execução

```bash
git clone https://github.com/carlos0ff/php-tips.git

cd php-tips/blog-pagination

composer install
```

Crie o banco `blog_pagination`, carregue as tabelas e os dados de exemplo:

```bash
mysql -h 127.0.0.1 -P 3307 -u developement -p blog_pagination < database/schema.sql

mysql -h 127.0.0.1 -P 3307 -u developement -p blog_pagination < database/seed.sql
```

Os usuários do seed usam a senha `12345678`. Rodar o `schema.sql` de novo apaga e recria as tabelas.

Ajuste `source/Config.php` com os dados da sua conexão:

```php
const DATA_LAYER_CONFIG = [
    "driver" => "mysql",
    "host" => "127.0.0.1",
    "port" => "3307",
    "dbname" => "blog_pagination",
    "username" => "developement",
    "passwd" => "Php@8#K2",
    // ...
];
```

> **Segurança:** não faça commit do `Config.php` com credenciais reais.

## Referências

- [Videoaula PHP Tips #005](https://www.youtube.com/watch?v=2Ei8cQyp1hY&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [Playlist completa — PHP Tips](https://www.youtube.com/playlist?list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [CoffeeCode Paginator no GitHub](https://github.com/robsonvleite/paginator)
- [CoffeeCode DataLayer no GitHub](https://github.com/robsonvleite/datalayer)
- [Documentação oficial do Composer](https://getcomposer.org/doc/)

## Autor

**José Carlos da Silva Júnior**

[![GitHub](https://img.shields.io/badge/GitHub-carlos0ff-181717?style=for-the-badge&logo=github)](https://github.com/carlos0ff)

---

Projeto desenvolvido exclusivamente para fins educacionais, baseado na série PHP Tips da UpInside Treinamentos.
