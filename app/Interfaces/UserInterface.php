<?php

namespace App\Interfaces;

interface UserInterface
{
    public function getUsers($searchTerm);
    public function getUserById($id);
    public function createUser(array $data);
    public function updateUser($id, array $data);
    public function deleteUser($id);
}
