<?php

namespace App\Services\Impl;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Pagination\Paginator;
use App\Models\Role;

class UserServiceImpl implements UserService
{
    public function getUser(User $user)
    {
        return User::query()->paginate(10);
    }

    public function saveUser(string $name, string $email, string $password): void
    {
        User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => $password
        ]);
    }

    public function attachRoleId($role_id)
    {
        User::query()->addRole([
            'role_id' => $role_id
        ]);
    }
}
