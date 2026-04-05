<?php

namespace Src\Identity\User\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use Src\Identity\User\Domain\Repository\UserRepository;
use Src\Identity\User\Domain\ValueObject\Email;
use Src\Identity\User\Domain\ValueObject\UserId;
use Src\Identity\User\Infrastructure\Persistence\Eloquent\User;
use Src\Identity\User\Domain\Entity\User as UserEntity;

class EloquentUserRepository implements UserRepository
{

    public function getById(UserId $id): UserEntity
    {
        $user = User::query()->find($id->toInt());

        return new UserEntity(
            email: Email::fromString($user->email),
            password: $user->password,
            firstName: $user->name,
        );
    }

    public function save(UserEntity $user): void
    {
        $userModel = new User();
        $userModel->name = $user->firstName;
        $userModel->email = $user->email->toString();
        $userModel->password = $user->password;
        $userModel->save();
    }

    public function getByEmail(string $email): ?UserEntity
    {
        $user = User::query()->where('email', $email)->first();

        if (empty($user)) {
            return null;
        }

        return new UserEntity(
            email: Email::fromString($user->email),
            password: $user->password,
            firstName: $user->name,
            id: UserId::fromInt($user->id),
        );
    }
}
