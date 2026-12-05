# PHP Tips #001 — Composer Setup

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-Dependency_Manager-885630?style=for-the-badge&logo=composer&logoColor=white)
![UpInside](https://img.shields.io/badge/UpInside-PHP_Tips-orange?style=for-the-badge)

## Sobre o projeto

Projeto desenvolvido durante os estudos da série **PHP Tips**, da **UpInside Treinamentos**, com foco nos fundamentos do Composer, gerenciamento de dependências, configuração da IDE e carregamento automático de arquivos em PHP.

## Videoaula

**PHP TIPS #001 — Conhecendo o Composer e Configurando IDE**

[![PHP Tips #001](https://img.youtube.com/vi/Zl1ZgfM9rSQ/maxresdefault.jpg)](https://www.youtube.com/watch?v=Zl1ZgfM9rSQ&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

[![YouTube](https://img.shields.io/badge/YouTube-Assistir_videoaula-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/watch?v=Zl1ZgfM9rSQ&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

## Conteúdo estudado

- Configuração do ambiente de desenvolvimento PHP.
- Inicialização de projetos com Composer.
- Gerenciamento de dependências.
- Configuração do `composer.json`.
- Carregamento automático de arquivos.
- Definição de constantes de configuração.
- Organização da estrutura do projeto.
- Versionamento com Git e GitHub.

## Tecnologias utilizadas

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

## Instalação e execução

```bash
git clone https://github.com/carlos0ff/php-tips.git

cd php-tips/composer-setup

composer install

composer dump-autoload

php -S localhost:8000
```

Acesse: http://localhost:8000

## Referências

- [Videoaula PHP Tips #001](https://www.youtube.com/watch?v=Zl1ZgfM9rSQ&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [Playlist completa — PHP Tips](https://www.youtube.com/playlist?list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [Documentação oficial do PHP](https://www.php.net/docs.php)
- [Documentação oficial do Composer](https://getcomposer.org/doc/)

## Autor

**José Carlos da Silva Júnior**

[![GitHub](https://img.shields.io/badge/GitHub-carlos0ff-181717?style=for-the-badge&logo=github)](https://github.com/carlos0ff)

---

Projeto desenvolvido exclusivamente para fins educacionais, baseado na série PHP Tips da UpInside Treinamentos.
