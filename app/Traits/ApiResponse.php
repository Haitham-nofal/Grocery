<?php

namespace App\Traits;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

trait ApiResponse
{
    /**
     * Return a standardized success JSON response.
     */
    public function success(
        mixed $data = null,
        string $message = 'Operation successful.',
        int $status = Response::HTTP_OK,
        mixed $pagination = null
    ): JsonResponse {
        $response = [
            'success' => true,
            'message' => $message,
            'data' => $data,
        ];

        if ($pagination !== null) {
            $response['pagination'] = $pagination;
        }

        return response()->json($response, $status);
    }

    /**
     * Return a standardized success JSON response with pagination.
     */
    public function paginated(
        mixed $resource,
        string $message = 'Operation successful.',
        int $status = Response::HTTP_OK
    ): JsonResponse {
        if ($resource instanceof LengthAwarePaginator) {
            $data = $resource->items();
            $pagination = [
                'current_page' => $resource->currentPage(),
                'last_page' => $resource->lastPage(),
                'per_page' => $resource->perPage(),
                'total' => $resource->total(),
                'from' => $resource->firstItem(),
                'to' => $resource->lastItem(),
            ];
        } else {
            $resourceData = $resource->response()->getData(true);
            $data = $resourceData['data'];
            $pagination = [
                'current_page' => $resourceData['meta']['current_page'] ?? null,
                'last_page' => $resourceData['meta']['last_page'] ?? null,
                'per_page' => $resourceData['meta']['per_page'] ?? null,
                'total' => $resourceData['meta']['total'] ?? null,
                'from' => $resourceData['meta']['from'] ?? null,
                'to' => $resourceData['meta']['to'] ?? null,
                'links' => $resourceData['links'] ?? null,
            ];
        }

        return $this->success($data, $message, $status, $pagination);
    }

    /**
     * Return a standardized error JSON response.
     */
    public function error(
        string $message = 'An error occurred.',
        int $status = Response::HTTP_BAD_REQUEST,
        mixed $errors = null
    ): JsonResponse {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $status);

    }
}
