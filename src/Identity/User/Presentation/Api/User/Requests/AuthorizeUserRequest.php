<?php

namespace Src\Identity\User\Presentation\Api\User\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AuthorizeUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'email' => 'required|string|email',
            'password' => 'required|string',
        ];
    }
}
