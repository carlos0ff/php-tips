# PHP Tips #005 — Blog Pagination

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-Dependency_Manager-885630?style=for-the-badge&logo=composer&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![Paginator](https://img.shields.io/badge/CoffeeCode-Paginator_2.0-6D4C41?style=for-the-badge)
![UpInside](https://img.shields.io/badge/UpInside-PHP_Tips-orange?style=for-the-badge)

> **Em desenvolvimento:** por enquanto o projeto tem só a estrutura inicial (dependências e configuração).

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
├── source/
│   └── Config.php           # Constante DATA_LAYER_CONFIG com a conexão
├── vendor/
└── composer.json
```

## Instalação e execução

```bash
git clone https://github.com/carlos0ff/php-tips.git

cd php-tips/blog-pagination

composer install
```

Crie o banco `blog_pagination` e ajuste `source/Config.php` com os dados da sua conexão:

```php
const DATA_LAYER_CONFIG = [
    "driver" => "mysql",
    "host" => "127.0.0.1",
    "port" => "3307",
    "dbname" => "blog_pagination",
    "username" => "dev",
    "passwd" => "dev12345",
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
