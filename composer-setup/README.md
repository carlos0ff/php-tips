# PHP Tips #001 — Composer Setup

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-Dependency_Manager-885630?style=for-the-badge&logo=composer&logoColor=white)
![Status](https://img.shields.io/badge/Status-Completed-success?style=for-the-badge)

## Sobre o projeto

Projeto desenvolvido durante os estudos da série **PHP Tips**, da **UpInside Treinamentos**, com foco na configuração do ambiente de desenvolvimento PHP, gerenciamento de dependências com Composer e carregamento automático de arquivos.

## Objetivos

- Conhecer o Composer e suas funcionalidades.
- Configurar o ambiente de desenvolvimento PHP.
- Compreender o gerenciamento de dependências.
- Configurar o autoload do Composer.
- Trabalhar com constantes de configuração.
- Organizar a estrutura inicial de um projeto PHP.
- Utilizar o servidor de desenvolvimento nativo do PHP.

## Tecnologias

- PHP 8.4
- Composer
- Git
- GitHub

## Estrutura do projeto

```text
composer-setup/
├── config/
├── vendor/
├── composer.json
└── index.php
```

## Pré-requisitos

- PHP 8.4
- Composer
- Git

## Instalação e execução

Clone o repositório:

```bash
git clone https://github.com/carlos0ff/php-tips.git
```

Acesse o diretório do projeto:

```bash
cd php-tips/composer-setup
```

Instale as dependências:

```bash
composer install
```

Gere o autoload:

```bash
composer dump-autoload
```

Inicie o servidor de desenvolvimento:

```bash
php -S localhost:8000
```

Acesse: http://localhost:8000

## Conteúdo estudado

- Inicialização de projetos com `composer init`.
- Configuração do arquivo `composer.json`.
- Carregamento automático de arquivos com `autoload.files`.
- Definição de constantes utilizando `define()`.
- Inclusão do autoload no ponto de entrada da aplicação.
- Organização e versionamento de código.

## Referências

- [PHP Tips #001 — Conhecendo o Composer e configurando IDE](https://www.youtube.com/watch?v=Zl1ZgfM9rSQ)
- [Playlist PHP Tips — UpInside Treinamentos](https://www.youtube.com/playlist?list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [Documentação oficial do PHP](https://www.php.net/docs.php)
- [Documentação oficial do Composer](https://getcomposer.org/doc/)

## Autor

**José Carlos da Silva Júnior**

Desenvolvido para fins educacionais e aprimoramento dos conhecimentos em PHP.

[GitHub — carlos0ff](https://github.com/carlos0ff)

---

Projeto de estudo independente baseado no conteúdo educacional da UpInside Treinamentos.
