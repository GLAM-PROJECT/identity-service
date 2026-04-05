<?php

namespace Src\Identity\User\Application\Queries;

final readonly class AuthorizeUserQuery
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}
}
