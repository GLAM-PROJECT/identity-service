<?php

namespace Src\Identity\User\Presentation\Api\User;

use App\Http\Controllers\Controller;
use Src\Identity\User\Application\Commands\RegisterUserCommand;
use Src\Identity\User\Application\Handlers\RegisterUserHandler;
use Src\Identity\User\Presentation\Api\User\Requests\RegisterUserRequest;

class RegistrationController extends Controller
{
    public function __construct(private RegisterUserHandler $registerUserHandler)
    {
    }

    public function __invoke(RegisterUserRequest $request)
    {
        ($this->registerUserHandler)(new RegisterUserCommand(
            $request->email,
            $request->password,
            $request->firstName,
        ));
    }
}
