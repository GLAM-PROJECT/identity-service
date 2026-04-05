<?php

namespace Src\Identity\User\Application\Commands;

final readonly class RegisterUserCommand
{
    public function __construct(
        public string $email,
        public string $password,
        public string $firstName,
    ) {}
}
