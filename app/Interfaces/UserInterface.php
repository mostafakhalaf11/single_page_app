<?php

namespace App\Interfaces;

interface UserInterface
{
    public function getUsers($searchTerm);
    public function getUserById($userId);
    public function createUser(array $userData);
    public function updateUser($userId, array $userData);
    public function deleteUser($userId);
}
