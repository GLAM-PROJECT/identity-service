<?php

namespace Src\Identity\User\Infrastructure\Services;

use Illuminate\Support\Facades\Hash;
use Src\Identity\User\Domain\Services\PasswordHasher;

final readonly class LaravelPasswordHasher implements PasswordHasher
{
    public function hash(string $password): string
    {
        return Hash::make($password);
    }

    public function verify(string $password, string $hash): bool
    {
        return Hash::check($password, $hash);
    }
}
