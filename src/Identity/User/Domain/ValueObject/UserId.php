<?php

namespace Src\Identity\User\Domain\ValueObject;

use InvalidArgumentException;

class UserId
{
    public static function fromInt(int $id): UserId
    {
        self::ensureIsValid($id);

        return new self($id);
    }

    private function __construct(private int $id)
    {
    }

    public function toInt(): int
    {
        return $this->id;
    }

    private static function ensureIsValid(int $id): void
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Invalid PostId given');
        }
    }
}
