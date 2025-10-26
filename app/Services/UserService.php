<?php

namespace App\Services;

use App\Models\User;

interface UserService
{
    public function getUser(User $user);

    public function saveUser(string $name, string $email, string $password): void;

    public function attachRoleId($role_id);
}
