<?php

require __DIR__ . "/../vendor/autoload.php";

// use CoffeeCode\DataLayer\Connect;

// $connect = Connect::getInstance(DATABASE);
// $error = Connect::getError();

// if ($error) {
//     echo $error->getMessage();
//     die();
// }

//var_dump(true);

// $query = $connect->query("SELECT * FROM users");


// echo "<pre>";
// var_dump($query->fetchAll());
// echo "</pre>";

use Source\Models\User;

$user = new User();
$listers = $user->find()->fetch(true);

// echo "<pre>";
// var_dump($listers);
// echo "</pre>";

// var_dump($listers->addresses());
// die();

/** @var User $lister **/
// foreach ($listers ?? [] as $lister) {
//     echo "<p style='color: blue; font-weight: bold; text-transform: uppercase;'>User: ";
//     echo "<span style='color: black; font-weight: normal;'>{$lister->first_name} {$lister->last_name}</span>";
//     echo "</p>";

//     echo "<hr>";

//     // var_dump($lister->addresses());
//     echo "<p style='color: red; font-weight: bold; text-transform: uppercase;'>Addresses:</p>";
//     echo "<p style='color: black;'>{$lister->addresses()}</p>";
//     echo "<hr><br>";
// }


foreach ($listers as $lister) {

    echo "<pre>";
    var_dump([$lister->first_name, $lister->last_name]);
    echo "</pre>";

    foreach ($lister->addresses() as $addresses) {
        echo "<pre>";
        var_dump([ $addresses->street, $addresses->number]);
        echo "</pre>";
    }
}



