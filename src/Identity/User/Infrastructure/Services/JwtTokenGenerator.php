<?php

namespace Src\Identity\User\Infrastructure\Services;

use Firebase\JWT\JWT;
use Src\Identity\User\Domain\Entity\User;
use Src\Identity\User\Domain\Services\TokenGenerator;

class JwtTokenGenerator implements TokenGenerator
{

    public function generate(User $user): string
    {
        $privateKey = config('jwt.private_key');

        $payload = [
            'iss' => config('jwt.issuer'),
            'sub' => (string) $user->email->toString(), // Или $user->userId->value, если используешь UUID
            'iat' => time(),
            'exp' => time() + config('jwt.ttl'),
            // Можно добавить дополнительные данные (claims)
            'first_name' => $user->firstName,
        ];

        // Используем алгоритм RS256 вместо HS256
        return JWT::encode($payload, $privateKey, 'RS256');
    }
}
