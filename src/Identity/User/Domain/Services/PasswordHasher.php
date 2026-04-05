<?php

namespace Src\Identity\User\Domain\Services;

interface PasswordHasher
{
    public function hash(string $password): string;
    public function verify(string $password, string $hash): bool;
}
