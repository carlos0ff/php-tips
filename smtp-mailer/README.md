# PHP Tips #003 — SMTP Mailer

![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Composer](https://img.shields.io/badge/Composer-Dependency_Manager-885630?style=for-the-badge&logo=composer&logoColor=white)
![PHPMailer](https://img.shields.io/badge/PHPMailer-7.x-2E7D32?style=for-the-badge)
![UpInside](https://img.shields.io/badge/UpInside-PHP_Tips-orange?style=for-the-badge)

## Sobre o projeto

Projeto desenvolvido durante os estudos da série **PHP Tips**, da **UpInside Treinamentos**, com foco no envio de e-mails autenticados via SMTP utilizando a biblioteca **PHPMailer**.

A aplicação encapsula o PHPMailer em uma classe `Email` com interface fluente (`add()`, `attach()`, `send()` e `error()`), lê as credenciais do servidor SMTP a partir de um arquivo `.env` e monta o corpo da mensagem com um template HTML responsivo.

## Videoaula

**PHP TIPS #003 — Enviando e-mails autenticados em SMTP com PHPMailer**

[![PHP Tips #003](https://img.youtube.com/vi/VOYnS_1qA8w/maxresdefault.jpg)](https://www.youtube.com/watch?v=VOYnS_1qA8w&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

[![YouTube](https://img.shields.io/badge/YouTube-Assistir_videoaula-FF0000?style=for-the-badge&logo=youtube&logoColor=white)](https://www.youtube.com/watch?v=VOYnS_1qA8w&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)

## Conteúdo estudado

- Instalação do PHPMailer com Composer.
- Configuração de um servidor SMTP autenticado (host, porta, usuário e senha).
- Criptografia da conexão com STARTTLS na porta 587.
- Criação de uma classe de suporte para encapsular o PHPMailer.
- Métodos encadeados (interface fluente) retornando `$this`.
- Envio de mensagens em HTML com codificação UTF-8.
- Adição de anexos ao e-mail.
- Tratamento de erros com exceções.
- Separação das credenciais do código-fonte com arquivo `.env`.
- Templates HTML profissionais para e-mail.

## Tecnologias utilizadas

- PHP 8.4
- Composer
- PHPMailer 7
- SMTP (Gmail)
- Git
- GitHub

## Estrutura do projeto

```text
smtp-mailer/
├── source/
│   ├── Config.php           # Lê o .env e define a constante MAIL
│   └── Support/
│       ├── Email.php        # Classe que encapsula o PHPMailer
│       └── Template.php     # Renderiza templates HTML com {{variaveis}}
├── templates/
│   └── email.html           # Template HTML do e-mail
├── vendor/
├── .env.example             # Modelo das credenciais SMTP
├── composer.json
└── index.php                # Exemplo de envio
```

## Instalação e execução

```bash
git clone https://github.com/carlos0ff/php-tips.git

cd php-tips/smtp-mailer

composer install

cp .env.example .env
```

Preencha o `.env` com os dados do seu servidor SMTP:

```dotenv
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USER=seu-email@gmail.com
MAIL_PASSWD=sua-senha-de-app-de-16-letras
MAIL_FROM_NAME="Seu Nome"
MAIL_FROM_EMAIL=seu-email@gmail.com
```

Ajuste o destinatário em `index.php` e execute:

```bash
php index.php
```

> **Gmail:** o Gmail não aceita a senha normal da conta via SMTP. Ative a verificação em duas etapas e gere uma **senha de app** (16 letras) em [myaccount.google.com/apppasswords](https://myaccount.google.com/apppasswords). Use essa senha em `MAIL_PASSWD`.

> **Segurança:** o arquivo `.env` está no `.gitignore` e nunca deve ser versionado.

## Exemplo de uso

```php
use Source\Support\Email;
use Source\Support\Template;

$body = Template::render(__DIR__ . "/templates/email.html", [
    "subject"     => "Bem-vindo ao PHP Tips!",
    "preheader"   => "Seu cadastro foi confirmado.",
    "brand"       => "PHP Tips",
    "title"       => "Seu cadastro foi confirmado",
    "name"        => "Fulano",
    "content"     => "<p>Que bom ter você por aqui!</p>",
    "button_text" => "Acessar a playlist",
    "button_url"  => "https://www.youtube.com/playlist?list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d",
    "sender"      => MAIL["from_name"],
]);

$email = new Email();

$email->add("Bem-vindo ao PHP Tips!", $body, "Fulano", "fulano@exemplo.com")
    ->attach("files/arquivo.pdf", "Arquivo.pdf")
    ->send();

if ($email->error()) {
    echo $email->error()->getMessage();
}
```

Os valores do template são escapados com `htmlspecialchars`, exceto `content`, que aceita HTML.

## Referências

- [Videoaula PHP Tips #003](https://www.youtube.com/watch?v=VOYnS_1qA8w&list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [Playlist completa — PHP Tips](https://www.youtube.com/playlist?list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d)
- [PHPMailer no GitHub](https://github.com/PHPMailer/PHPMailer)
- [Senhas de app do Google](https://support.google.com/accounts/answer/185833)
- [Documentação oficial do PHP](https://www.php.net/docs.php)
- [Documentação oficial do Composer](https://getcomposer.org/doc/)

## Autor

**José Carlos da Silva Júnior**

[![GitHub](https://img.shields.io/badge/GitHub-carlos0ff-181717?style=for-the-badge&logo=github)](https://github.com/carlos0ff)

---

Projeto desenvolvido exclusivamente para fins educacionais, baseado na série PHP Tips da UpInside Treinamentos.
