<?php

namespace Src\Identity\User\Domain\Repository;

use Src\Identity\User\Domain\Entity\User;
use Src\Identity\User\Domain\ValueObject\UserId;

interface UserRepository
{
    public function getById(UserId $id): User;

    public function save(User $user): void;

    public function getByEmail(string $email): ?User;
}
