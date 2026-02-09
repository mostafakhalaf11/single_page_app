<?php

namespace App\Services;

use App\Factories\UserRegistrationFactory;
use App\Models\User;

class UserRegistrationService
{
    public UserRegistrationFactory $userRegistrationFactory;
    /**
     * Create a new class instance.
     */
    public function __construct(UserRegistrationFactory $userRegistrationFactory)
    {
        $this->userRegistrationFactory = $userRegistrationFactory;
    }

    /**
     * Register a new user with the provided data.
     * @param array $data
     * @return User
     */
    public function register(array $data): User
    {
        // Handle avatar upload if present
        if (isset($data['avatar'])) {
            $data['avatar'] = $data['avatar']->store('avatars', 'public');
        }
        // create user instance using factory
        $user = $this->userRegistrationFactory->create($data);
        // Save the user to the database
        $user->save();
        // Additional logic can be added here, such as sending a welcome email, logging the registration, etc.
        return $user;
    }
}
