<?php

namespace Src\Identity\User\Application\Queries\Handlers;

use Exception;
use Src\Identity\User\Application\Queries\AuthorizeUserQuery;
use Src\Identity\User\Domain\Repository\UserRepository;
use Src\Identity\User\Domain\Services\PasswordHasher;
use Src\Identity\User\Domain\Services\TokenGenerator;
use Src\Identity\User\Domain\ValueObject\Email;

class AuthorizeUserHandler
{
    public function __construct(
        private UserRepository $repository,
        private PasswordHasher $hasher,
        private TokenGenerator $tokenGenerator,
    ) {}

    public function __invoke(AuthorizeUserQuery $query): string|bool
    {
        $user = $this->repository->getByEmail(
            Email::fromString($query->email)->toString()
        );

        if ($this->hasher->verify($query->password, $user->password)) {
            return $this->tokenGenerator->generate($user);
        }

        return false;
    }
}
