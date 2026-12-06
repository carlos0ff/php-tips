<?php

require __DIR__ . "/../vendor/autoload.php";


use Source\Models\User;
use Source\Models\Address;

/**
 * This script demonstrates the creation of a new user and associated addresses using the User and Address models.
 */
$user = new User();
$user->first_name = "João";
$user->last_name = "Gomes";
$user->email = "joao.gomes@example.com";
$user->save();

/**
 * Addresses associated with the user can be retrieved using the addresses() method.
 */
$addr = new Address();
$addr->add($user, "Nome da rua", "22", "Corno");
$addr->save();

/**
 * The following code demonstrates how to retrieve and display the user's information along with their associated addresses.
 */
echo "<pre>";
var_dump($user);
echo "</pre>";
