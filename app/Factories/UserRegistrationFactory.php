<?php

namespace App\Factories;

use App\Models\User;

class UserRegistrationFactory
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }
    /**
     * Create a new user instance.
     * @param array $data
     * @return User
     */
    public function create(array $data): User
    {
        return new User($data);
    }
}
