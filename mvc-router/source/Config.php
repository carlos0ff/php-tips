<?php

/**
 * [ Site Config ] URL base usada pelo CoffeeCode Router
 */
const ROOT = "http://localhost/php-tips/mvc-router";

/**
 * @param string|null $uri
 * @return string
 */
function url(?string $uri = null): string
{
    if ($uri) {
        return ROOT . "/" . ltrim($uri, "/");
    }

    return ROOT;
}
