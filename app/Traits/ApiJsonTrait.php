<?php

namespace App\Traits;

trait ApiJsonTrait
{
    public function successApiTrait(mixed $data = null, string $message = 'Operation successful.', int $status = 200)
    {
        return response()->json([
            'status'  => true,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }

    public function errorApiTrait(string $message = 'An error occurred.', mixed $data = null, int $status = 404)
    {
        return response()->json([
            'status'  => false,
            'message' => $message,
            'data'    => $data,
        ], $status);
    }
}
