<?php

namespace Src\Identity\User\Application\Handlers;

use DomainException;
use Src\Identity\User\Application\Commands\RegisterUserCommand;
use Src\Identity\User\Domain\Entity\User;
use Src\Identity\User\Domain\Repository\UserRepository;
use Src\Identity\User\Domain\Services\PasswordHasher;
use Src\Identity\User\Domain\ValueObject\Email;

final readonly class RegisterUserHandler
{
    public function __construct(
        private UserRepository $repository,
        private PasswordHasher $hasher,
    ) {}

    public function __invoke(RegisterUserCommand $command): void
    {
        if ($this->repository->getByEmail($command->email)) {
            throw new DomainException('Email already exists');
        }

        $user = User::create(
            email: Email::fromString($command->email),
            password: $this->hasher->hash($command->password),
            firstName: $command->firstName,
        );

        $this->repository->save($user);
    }
}
