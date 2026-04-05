<?php

namespace Src\Identity\User\Domain\Entity;

use Src\Identity\User\Domain\ValueObject\Email;
use Src\Identity\User\Domain\ValueObject\UserId;

final readonly class User
{
    public function __construct(
        public Email $email,
        public string $password,
        public string $firstName,
        private readonly ?UserId $id = null,
    ) {}

    public static function create(Email $email, string $password, string $firstName): self
    {
        return new self(email: $email, password: $password, firstName:  $firstName);
    }

    public function getId()
    {
        return $this->id->toInt();
    }
}
