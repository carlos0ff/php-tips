<?php

namespace Source\Models;

use CoffeeCode\DataLayer\DataLayer;

/**
 * User class represents a user entity in the application.
 */
class User extends DataLayer
{
    /**
     * User constructor.
     */
    public function __construct() {
        parent::__construct("users", ["first_name", "last_name"]);
    }

    /**
     * Returns all addresses associated with the user.
     * @return Address
     */
    public function addresses()
    {
        return (new Address())->find("user_id = :user_id", "user_id={$this->id}")->fetch(true);
    }
}
