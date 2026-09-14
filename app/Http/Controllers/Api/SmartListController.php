<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SmartList\StoreSmartListRequest;
use App\Http\Requests\SmartList\UpdateSmartListRequest;
use App\Http\Resources\SmartListResource;
use App\Models\SmartList;
use App\Services\SmartList\SmartListService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmartListController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly SmartListService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = (int) $request->input('perPage', 5);

        $lists = $this->service->getUserLists(
            $request->user(),
            $perPage
        );

        return $this->success(
            SmartListResource::collection($lists),
            'Smart Lists retrieved successfully.'
        );
    }

    public function store(StoreSmartListRequest $request): JsonResponse
    {
        $smartList = $this->service->create(
            $request->user(),
            $request->validated()
        );

        return $this->success(
            new SmartListResource($smartList),
            'Smart List created successfully.',
            201
        );
    }

    public function show(
        Request $request,
        SmartList $smartList
    ): JsonResponse {
        $this->ensureOwnership($request, $smartList);

        $smartList->load([
            'items.product',
        ]);

        return $this->success(
            new SmartListResource($smartList),
            'Smart List retrieved successfully.'
        );
    }

    public function update(
        UpdateSmartListRequest $request,
        SmartList $smartList
    ): JsonResponse {
        $this->ensureOwnership($request, $smartList);

        $smartList = $this->service->update(
            $smartList,
            $request->validated()
        );

        return $this->success(
            new SmartListResource($smartList),
            'Smart List updated successfully.'
        );
    }

    public function destroy(
        Request $request,
        SmartList $smartList
    ): JsonResponse {
        $this->ensureOwnership($request, $smartList);

        $this->service->delete($smartList);

        return $this->success(
            null,
            'Smart List deleted successfully.'
        );
    }

    private function ensureOwnership(
        Request $request,
        SmartList $smartList
    ): void {
        abort_unless(
            $smartList->user_id === $request->user()->id,
            403,
            'You are not authorized to access this Smart List.'
        );
    }
}