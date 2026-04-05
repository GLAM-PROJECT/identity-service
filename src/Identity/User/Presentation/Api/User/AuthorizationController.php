<?php

namespace Src\Identity\User\Presentation\Api\User;

use App\Http\Controllers\Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Src\Identity\User\Application\Queries\AuthorizeUserQuery;
use Src\Identity\User\Application\Queries\Handlers\AuthorizeUserHandler;
use Src\Identity\User\Presentation\Api\User\Requests\AuthorizeUserRequest;

class AuthorizationController extends Controller
{
    public function __construct(private AuthorizeUserHandler $authorizeUserHandler)
    {
    }

    public function __invoke(AuthorizeUserRequest $request)
    {
        $token = ($this->authorizeUserHandler)(new AuthorizeUserQuery(
            $request->email,
            $request->password,
        ));

        if (!$token) {
            throw new AuthorizationException('Неверный Email или пароль.');
        }

        return response()->json([
            'token' => $token,
        ]);
    }
}
