<?php

namespace App\Helpers;

class ApiResponse
{
    public static function success(array $data, string $message = 'Success', int $code = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            ...$data
        ], $code);
    }

    public static function error(string $message = 'Error', int $code = 400, mixed $data = null)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'data' => $data
        ], $code);
    }
}
