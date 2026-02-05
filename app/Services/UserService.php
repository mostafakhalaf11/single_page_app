<?php

namespace App\Services;

use App\Interfaces\UserInterface;
use App\Models\User;


class UserService
{
    public $userInterface;

    public function __construct(UserInterface $userInterface)
    {
        $this->userInterface = $userInterface;
    }

    public function getUsers($searchTerm = null)
    {
        return $this->userInterface->getUsers($searchTerm);
    }

    public function createUser(array $userData)
    {

        $userData['avatar'] = isset($userData['avatar']) ? $userData['avatar']->store('avatars', 'public') : null;
        return $this->userInterface->createUser($userData);
    }

    public function updateUser(User $user, array $userData)
    {
        if (isset($userData['avatar'])) {
            $userData['avatar'] = $userData['avatar']->store('avatars', 'public');
        } else {
            unset($userData['avatar']);
        }
        return $this->userInterface->updateUser($user->id, $userData);
    }

    public function deleteUser(User $user)
    {
        return $this->userInterface->deleteUser($user->id);
    }
}
