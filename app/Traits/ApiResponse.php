<?php
namespace App\Traits;
use Illuminate\Http\JsonResponse;
trait ApiResponse
{
    public function successResponse($data=null,string $message="success", $status = 200) :JsonResponse
    {
        return response()->json([
            'status' => true ,
            'message' => $message,
            'data' => $data
        ], $status);
    }
    public function errorResponse($error=null,string $message="Error", $status = 400) :JsonResponse
    {
        return response()->json([
            'status' => false ,
            'message' => $message,
            'data' => $error
        ], $status);
    }

}
