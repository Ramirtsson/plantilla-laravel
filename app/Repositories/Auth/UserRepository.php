<?php

namespace App\Repositories\Auth;

use App\Models\User;
use Illuminate\DataBase\Eloquent\Model;

class UserRepository
{
    public function findByEmail(string $email): ?User
    {
        return User::where('email',$email)->first();
    }

    public function findById(int $id): ?User
    {
        return User::where('id',$id)->first();
    }

    public function create(array $data): User
    {
        return User::create([
            'name'=> $data['name'],
            'email'=> $data['email'],
            'password'=> $data['password']
        ]);
    }

    public function update(User $user, array $data): User
    {
        return $user->update($data);
    }

    public function updateLastLogin(User $user): bool
    {
        return $user->update([
            'last_login_at' => now()
        ]);
    }
}