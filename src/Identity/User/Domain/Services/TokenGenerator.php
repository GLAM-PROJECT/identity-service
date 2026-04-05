<?php

namespace Src\Identity\User\Domain\Services;

use Src\Identity\User\Domain\Entity\User;

interface TokenGenerator
{
    public function generate(User $user): string;
}
