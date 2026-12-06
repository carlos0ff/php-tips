<?php

require __DIR__ . "/../vendor/autoload.php";


use Source\Models\User;

$user = (new User())->findById(20);


if(!$user) {
    echo "<p style='color: red; font-weight: bold; text-transform: uppercase;'>Usuário não encontrado.</p>";
}else {
    
}




