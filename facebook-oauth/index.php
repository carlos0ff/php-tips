<?php
ob_start();

require __DIR__ . "/vendor/autoload.php";

$name = "Carlos";

use League\OAuth2\Client\Provider\Facebook;

if (empty($_SESSION['authFace'])) {

    echo "Gustet";

    # OAUTH FACEBOOK
    $facebook = new Facebook([
        'clientId' => FACEBOOK["app_id"],
        'clientSecret' => FACEBOOK["app_secret"],
        'redirectUri' => FACEBOOK["app_redirect"],
        'graphApiVersion' => FACEBOOK["app_version"],
    ]);

    $authUrl = $facebook->getAuthorizationUrl(
        "scope" => ""
    );

}else{
    var_dump("Olá,{$name}");
}


ob_end_flush();
