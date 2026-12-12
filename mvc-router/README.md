# PHP Tips #004 — MVC Router

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-Dependency_Manager-885630?style=for-the-badge&logo=composer&logoColor=white)
![Apache](https://img.shields.io/badge/Apache-mod__rewrite-D22128?style=for-the-badge&logo=apache&logoColor=white)
![Router](https://img.shields.io/badge/CoffeeCode-Router_2.0-6D4C41?style=for-the-badge)
![UpInside](https://img.shields.io/badge/UpInside-PHP_Tips-orange?style=for-the-badge)

## Sobre o projeto

Projeto desenvolvido durante os estudos da série **PHP Tips**, da **UpInside Treinamentos**, com foco em roteamento de URLs amigáveis com o **CoffeeCode Router** e na separação entre rotas, controllers e views, base da arquitetura MVC.

## Videoaula

**PHP TIPS #004 — Rotas, callbacks e estrutura MVC com Router**

[![PHP Tips #004](https://img.youtube.com/vi/_7yG_K8gFbI/maxresdefault.jpg)](https://www.youtube.com/watch?v=_7yG_K8gFbI&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

[![YouTube](https://img.shields.io/badge/YouTube-Assistir_videoaula-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/watch?v=_7yG_K8gFbI&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

## Conteúdo estudado

- Instalação do CoffeeCode Router com Composer.
- URLs amigáveis com `.htaccess` e `mod_rewrite`.
- Definição de rotas `GET`, `POST` e `DELETE`.
- Parâmetros dinâmicos nas rotas (`/blog/{post_uri}`).
- Agrupamento de rotas com `group()` e namespace dos controllers com `namespace()`.
- Separador personalizado entre controller e método (`Web@home`).
- Ordem das rotas: regras dinâmicas acima das regras fixas.
- Tratamento de erros com `error()` e redirecionamento para `/ooops/{errcode}`.
- Envio de formulários com método simulado pelo campo `_method`.

## Tecnologias utilizadas

- PHP 8.4
- Composer
- CoffeeCode Router 2.0
- Apache com `mod_rewrite`
- Git
- GitHub

## Estrutura do projeto

```text
mvc-router/
├── source/
│   ├── App/
│   │   ├── Admin.php        # Controller da área administrativa
│   │   └── Web.php          # Controller das páginas públicas
│   └── Config.php           # Constante URL_BASE
├── Views/
│   └── contatc.php          # Formulário de contato
├── vendor/
├── .htaccess                # Reescreve as URLs para index.php?route=
├── composer.json
└── index.php                # Definição das rotas
```

## Rotas

| Método | Rota | Controller |
|---|---|---|
| GET | `/` | `Web@home` |
| GET | `/{filter}/{page}` | `Web@home` |
| GET | `/blog` | `Web@blog` |
| GET | `/blog/{post_uri}` | `Web@post` |
| GET | `/blog/categoria/{cat_uri}` | `Web@category` |
| GET, POST, DELETE | `/contato` | `Web@contact` |
| GET | `/contato/{sector}` | `Web@contact` |
| GET | `/admin` | `Admin@home` |
| GET | `/ooops/{errcode}` | `Web@error` |

## Instalação e execução

```bash
git clone https://github.com/carlos0ff/php-tips.git

cd php-tips/mvc-router

composer install
```

O roteador depende do `.htaccess` para as URLs amigáveis, então o projeto precisa rodar no **Apache** com `mod_rewrite` e `AllowOverride All`. O servidor embutido do PHP (`php -S`) ignora o `.htaccess`.

Com o repositório publicado em `http://localhost/php-tips`, ajuste `source/Config.php` se necessário:

```php
const URL_BASE = "http://localhost/php-tips/mvc-router";
```

Acesse: http://localhost/php-tips/mvc-router

## Exemplo de uso

```php
use CoffeeCode\Router\Router;

$router = new Router(URL_BASE, "@");
$router->namespace("Source\App");

$router->group("blog");
$router->get("/{post_uri}", "Web@post");

$router->dispatch();

if ($router->error()) {
    $router->redirect("/ooops/{$router->error()}");
}
```

## Referências

- [Videoaula PHP Tips #004](https://www.youtube.com/watch?v=_7yG_K8gFbI&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [Playlist completa — PHP Tips](https://www.youtube.com/playlist?list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [CoffeeCode Router no GitHub](https://github.com/robsonvleite/router)
- [Apache mod_rewrite](https://httpd.apache.org/docs/current/mod/mod_rewrite.html)
- [Documentação oficial do Composer](https://getcomposer.org/doc/)

## Autor

**José Carlos da Silva Júnior**

[![GitHub](https://img.shields.io/badge/GitHub-carlos0ff-181717?style=for-the-badge&logo=github)](https://github.com/carlos0ff)

---

Projeto desenvolvido exclusivamente para fins educacionais, baseado na série PHP Tips da UpInside Treinamentos.
