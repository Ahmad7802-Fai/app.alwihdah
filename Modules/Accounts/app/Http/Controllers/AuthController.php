<?php

namespace Modules\Accounts\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Core\Traits\HasApiResponse;
use Modules\Accounts\DTOs\UserDTO;
use Modules\Accounts\Services\RegisterService;
use Modules\Accounts\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
    use HasApiResponse;

    public function register(
        RegisterRequest $request,
        RegisterService $service
    ) {
        $dto = new UserDTO(
            name: $request->name,
            email: $request->email,
            password: $request->password,
        );

        $user = $service->handle($dto);

        return $this->successResponse(
            $user,
            'User registered successfully',
            201
        );
    }
}