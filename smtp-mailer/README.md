# PHP Tips #003 — SMTP Mailer

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-Dependency_Manager-885630?style=for-the-badge&logo=composer&logoColor=white)
![PHPMailer](https://img.shields.io/badge/PHPMailer-6.0.7-2E7D32?style=for-the-badge)
![UpInside](https://img.shields.io/badge/UpInside-PHP_Tips-orange?style=for-the-badge)

## Sobre o projeto

Projeto desenvolvido durante os estudos da série **PHP Tips**, da **UpInside Treinamentos**, com foco no envio de e-mails autenticados via SMTP utilizando a biblioteca **PHPMailer**.

O código segue o original da aula ([johnatadavi/phptips — ep03](https://github.com/johnatadavi/phptips/tree/master/ep03)): uma classe `Email` que encapsula o PHPMailer com interface fluente (`add()`, `attach()`, `send()` e `error()`).

## Videoaula

**PHP TIPS #003 — Enviando e-mails autenticados em SMTP com PHPMailer**

[![PHP Tips #003](https://img.youtube.com/vi/VOYnS_1qA8w/maxresdefault.jpg)](https://www.youtube.com/watch?v=VOYnS_1qA8w&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

[![YouTube](https://img.shields.io/badge/YouTube-Assistir_videoaula-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/watch?v=VOYnS_1qA8w&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

## Conteúdo estudado

- Instalação do PHPMailer com Composer.
- Configuração de um servidor SMTP autenticado (host, porta, usuário e senha).
- Conexão criptografada com STARTTLS na porta 587.
- Classe de suporte para encapsular o PHPMailer.
- Métodos encadeados (interface fluente) retornando `$this`.
- Envio de mensagens em HTML com codificação UTF-8.
- Adição de anexos ao e-mail.
- Tratamento de erros com exceções.

## Tecnologias utilizadas

- PHP 8.4
- Composer
- PHPMailer 6.0.7
- SMTP (Gmail)
- Git
- GitHub

## Estrutura do projeto

```text
smtp-mailer/
├── files/
│   ├── 01.png               # Anexos de exemplo
│   └── 02.png
├── source/
│   ├── Config.php           # Constante MAIL com os dados do servidor SMTP
│   └── Support/
│       └── Email.php        # Classe que encapsula o PHPMailer
├── vendor/
├── composer.json
└── index.php                # Exemplo de envio
```

## Instalação e execução

```bash
git clone https://github.com/carlos0ff/php-tips.git

cd php-tips/smtp-mailer

composer install
```

Preencha `source/Config.php` com os dados do seu servidor SMTP:

```php
define("MAIL", [
    "host" => "smtp.gmail.com",
    "port" => "587",
    "user" => "seu-email@gmail.com",
    "passwd" => "sua-senha-de-app",
    "from_name" => "Seu Nome",
    "from_email" => "seu-email@gmail.com"
]);
```

Ajuste o destinatário em `index.php` e execute:

```bash
php index.php
```

> **Gmail:** o Gmail não aceita a senha normal da conta via SMTP. Ative a verificação em duas etapas e gere uma **senha de app** (16 letras) em [myaccount.google.com/apppasswords](https://myaccount.google.com/apppasswords).

> **Segurança:** não faça commit do `Config.php` com a sua senha preenchida.

## Exemplo de uso

```php
use Source\Support\Email;

$email = new Email();

$email->add(
    "Hello World!",
    "<h1>GG test email!</h1>É bom ter funcionado.",
    "Nome do destinatário",
    "destinatario@exemplo.com"
)->attach(
    "files/01.png",
    "GGPHP"
)->send();

if (!$email->error()) {
    var_dump(true);
} else {
    echo $email->error()->getMessage();
}
```

## Referências

- [Videoaula PHP Tips #003](https://www.youtube.com/watch?v=VOYnS_1qA8w&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [Código original da aula — ep03](https://github.com/johnatadavi/phptips/tree/master/ep03)
- [Playlist completa — PHP Tips](https://www.youtube.com/playlist?list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [PHPMailer no GitHub](https://github.com/PHPMailer/PHPMailer)
- [Senhas de app do Google](https://support.google.com/accounts/answer/185833)

## Autor

**José Carlos da Silva Júnior**

[![GitHub](https://img.shields.io/badge/GitHub-carlos0ff-181717?style=for-the-badge&logo=github)](https://github.com/carlos0ff)

---

Projeto desenvolvido exclusivamente para fins educacionais, baseado na série PHP Tips da UpInside Treinamentos.
