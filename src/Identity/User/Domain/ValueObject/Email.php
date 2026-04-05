<?php

declare(strict_types=1);

namespace Src\Identity\User\Domain\ValueObject;

use InvalidArgumentException;

class Email
{
    private function __construct(private string $value)
    {
    }

    public static function fromString(string $value): Email
    {
        self::ensureIsValid($value);
        return new self($value);
    }

    public function toString(): string
    {
        return $this->value;
    }

    private static function ensureIsValid(string $value): void
    {
        if (!str_contains($value, '@')) {
            throw new InvalidArgumentException('Email address is not valid');
        }

        $parts = explode('@', $value);

        if (count($parts) !== 2) {
            throw new InvalidArgumentException('Email address is not valid');
        }

        if (!str_contains($parts[1], '.')) {
            throw new InvalidArgumentException('Email address is not valid');
        }
    }
}
