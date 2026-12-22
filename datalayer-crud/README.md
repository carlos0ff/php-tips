# PHP Tips #002 — DataLayer CRUD

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-Dependency_Manager-885630?style=for-the-badge&logo=composer&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![DataLayer](https://img.shields.io/badge/CoffeeCode-DataLayer_2.0-6D4C41?style=for-the-badge)
![UpInside](https://img.shields.io/badge/UpInside-PHP_Tips-orange?style=for-the-badge)

## Sobre o projeto

Projeto desenvolvido durante os estudos da série **PHP Tips**, da **UpInside Treinamentos**, com foco em persistência de dados com a biblioteca **CoffeeCode DataLayer**: models que estendem `DataLayer` e um CRUD completo (criar, ler, atualizar e excluir) sobre um banco MySQL.

## Videoaula

**PHP TIPS #002 — CRUD do jeito certo: abstração de banco de dados com Data Layer**

[![PHP Tips #002](https://img.youtube.com/vi/eD067TOeE-k/maxresdefault.jpg)](https://www.youtube.com/watch?v=eD067TOeE-k&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

[![YouTube](https://img.shields.io/badge/YouTube-Assistir_videoaula-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/watch?v=eD067TOeE-k&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

## Conteúdo estudado

- Instalação do CoffeeCode DataLayer com Composer.
- Configuração da conexão PDO com a constante `DATA_LAYER_CONFIG`.
- Criação de models estendendo a classe `DataLayer`.
- Definição de tabela, campos obrigatórios, chave primária e timestamps.
- Relacionamento entre models (`User` → `Address`).
- Consultas com `find()`, `findById()` e `fetch()`.
- Persistência com `save()`.

## Tecnologias utilizadas

- PHP 8.4
- Composer
- CoffeeCode DataLayer 2.0
- MySQL
- Git
- GitHub

## Estrutura do projeto

```text
datalayer-crud/
├── exemples/
│   ├── create.php           # Cria um usuário e um endereço
│   ├── read.php             # Lista os usuários
│   ├── update.php           # Atualiza um usuário
│   └── delete.php           # Busca o usuário a excluir (em andamento)
├── source/
│   ├── Config.php           # Constante DATA_LAYER_CONFIG com a conexão
│   └── Models/
│       ├── Address.php      # Model da tabela addresses
│       └── User.php         # Model da tabela users
├── vendor/
└── composer.json
```

## Instalação e execução

```bash
git clone https://github.com/carlos0ff/php-tips.git

cd php-tips/datalayer-crud

composer install
```

Crie o banco e ajuste `source/Config.php` com os dados da sua conexão:

```php
const DATA_LAYER_CONFIG = [
    "driver" => "mysql",
    "host" => "127.0.0.1",
    "port" => "3307",
    "dbname" => "datalayer_crud",
    "username" => "developement",
    "passwd" => "Php@8#K2",
    // ...
];
```

Execute os exemplos:

```bash
php -S localhost:8000
```

Acesse: http://localhost:8000/exemples/read.php

> **Segurança:** não faça commit do `Config.php` com credenciais reais.

## Exemplo de uso

```php
use Source\Models\User;

$user = new User();
$user->first_name = "João";
$user->last_name = "Gomes";
$user->email = "joao.gomes@example.com";
$user->save();

$users = (new User())->find()->fetch(true);
```

## Referências

- [Videoaula PHP Tips #002](https://www.youtube.com/watch?v=eD067TOeE-k&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [Playlist completa — PHP Tips](https://www.youtube.com/playlist?list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [CoffeeCode DataLayer no GitHub](https://github.com/robsonvleite/datalayer)
- [Documentação oficial do PHP — PDO](https://www.php.net/manual/pt_BR/book.pdo.php)
- [Documentação oficial do Composer](https://getcomposer.org/doc/)

## Autor

**José Carlos da Silva Júnior**

[![GitHub](https://img.shields.io/badge/GitHub-carlos0ff-181717?style=for-the-badge&logo=github)](https://github.com/carlos0ff)

---

Projeto desenvolvido exclusivamente para fins educacionais, baseado na série PHP Tips da UpInside Treinamentos.
