<?php

namespace Modules\Accounts\Services;

use Illuminate\Support\Facades\Hash;
use Modules\Accounts\DTOs\UserDTO;
use Modules\Accounts\Repositories\UserRepository;

class RegisterService
{
    public function __construct(
        protected UserRepository $repository
    ) {}

    public function handle(UserDTO $dto)
    {
        return $this->repository->create([
            'name' => $dto->name,
            'email' => $dto->email,
            'password' => Hash::make($dto->password),
        ]);
    }
}