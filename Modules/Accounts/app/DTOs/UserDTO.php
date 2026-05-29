<?php

namespace Modules\Accounts\DTOs;

use App\Core\DTOs\BaseDTO;

class UserDTO extends BaseDTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
    ) {}
}