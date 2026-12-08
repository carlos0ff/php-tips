<?php

require __DIR__ . "/vendor/autoload.php";

use Source\Support\Email;
use Source\Support\Template;

$email = new Email();

$subject = "Bem-vindo ao PHP Tips!";

/**
 * Destinatário de teste: o próprio remetente configurado no .env
 */
$recipientName = MAIL["from_name"];
$recipientEmail = MAIL["from_email"];

/**
 * Monta o corpo do e-mail a partir do template HTML
 */
$body = Template::render(__DIR__ . "/templates/email.html", [
    "subject" => $subject,
    "preheader" => "Seu cadastro foi confirmado. Veja os próximos passos.",
    "brand" => "PHP Tips",
    "logo" => "cid:logo",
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
$email->add($subject, $body, $recipientName, $recipientEmail)
    ->embed(__DIR__ . "/templates/logo.png", "logo");

/**
 * Anexos opcionais: só entram se o arquivo existir na pasta files/
 */
$attachments = [
    __DIR__ . "/files/01.png" => "GGPHP.png",
    __DIR__ . "/files/02.png" => "JPEG.png",
];

foreach ($attachments as $filePath => $fileName) {
    if (is_file($filePath)) {
        $email->attach($filePath, $fileName);
    }
}

$email->send();

if (!$email->error()) {
    echo "<p>E-mail enviado com sucesso para <strong>" . htmlspecialchars($recipientEmail) . "</strong>.</p>";
} else {
    echo "<p>Erro ao enviar: " . htmlspecialchars($email->error()->getMessage()) . "</p>";
}
