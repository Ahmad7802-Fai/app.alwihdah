<?php

namespace App\Core\Traits;

use App\Core\Responses\ApiResponse;

trait HasApiResponse
{
    protected function successResponse(
        mixed $data = null,
        string $message = 'Success',
        int $status = 200
    ) {
        return ApiResponse::success($data, $message, $status);
    }

    protected function errorResponse(
        string $message = 'Error',
        int $status = 400,
        mixed $errors = null
    ) {
        return ApiResponse::error($message, $status, $errors);
    }
}