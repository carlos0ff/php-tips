<?php

namespace Source\Models;

use CoffeeCode\DataLayer\DataLayer;
use Source\Models\User;

/**
 * Address class represents an address entity in the application.
 */
class Address extends DataLayer
{
    /**
     * Address constructor.
     */
    public function __construct()
    {
        parent::__construct("addresses", ["user_id"], "addr_id", true);
    }

    /**
     * Add a new address for a user.
     * @param User $user
     * @param string $street
     * @param string $number
     * @return Address
     */
    public function add(User $user, string $street, string $number): Address
    {
        $this->user_id = $user->id;
        $this->street = $street;
        $this->number = $number;

        // $this->save();

        return $this;
    }
}


