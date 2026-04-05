<?php

namespace Src\Identity\User\Infrastructure\Persistence\Eloquent;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $email
 * @property string $password
 * @property string $name
 */
class User extends Model
{
    protected $table = 'users';
}
