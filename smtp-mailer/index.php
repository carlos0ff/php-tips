<?php

require __DIR__ . "/vendor/autoload.php";

use Source\Support\Email;
use Source\Support\Template;

$email = new Email();

$subject = "Bem-vindo ao PHP Tips!";
$recipientName = "Johnata Davi";

/**
 * Monta o corpo do e-mail a partir do template HTML
 */
$body = Template::render(__DIR__ . "/templates/email.html", [
    "subject" => $subject,
    "preheader" => "Seu cadastro foi confirmado. Veja os próximos passos.",
    "brand" => "PHP Tips",
    "title" => "Seu cadastro foi confirmado",
    "name" => $recipientName,
    "content" => "<p style=\"margin:0 0 16px 0;\">Que bom ter você por aqui! A partir de agora você recebe "
        . "dicas práticas de PHP, exemplos de código e novidades da série.</p>"
        . "<p style=\"margin:0;\">Para começar, acesse a playlist completa e assista aos episódios no seu ritmo.</p>",
    "button_text" => "Acessar a playlist",
    "button_url" => "https://youtube.com/playlist?list=PLG-mONpa_CAI31j9Jf--S10-P4djFcM4d",
    "sender" => MAIL["from_name"],
]);

/**
 * Add email data and send it
 *
 */
$email->add(
    $subject,
    $body,
    $recipientName,
    "infojohnata@gmail.com"
)->attach(
    "files/01.png",
    "GGPHP"
)->attach(
    "files/02.png",
    "JPEG"
)->send();

if (!$email->error()) {
    var_dump(true);
} else {
    echo $email->error()->getMessage();
}

/*echo "<pre>";
var_dump($email);
echo "</pre>";*/
