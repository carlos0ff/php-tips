<?php

/**
 *
 */
const URL_ROOT = "http://localhost/php-tips/blog-pagination/?page=";


/**
 * [ Data Layer Config ] Configurações do DataLayer
 */
const DATA_LAYER_CONFIG = [
    "driver" => "mysql",
    "host" => "127.0.0.1",
    "port" => "3307",
    "dbname" => "blog_pagination",
    "username" => "developement",
    "passwd" => "Php@8#K2",
    "options" => [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
        PDO::ATTR_CASE => PDO::CASE_NATURAL
    ]
];


