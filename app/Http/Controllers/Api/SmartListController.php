<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SmartList\StoreSmartListItemRequest;
use App\Http\Requests\SmartList\StoreSmartListRequest;
use App\Http\Requests\SmartList\UpdateSmartListItemRequest;
use App\Http\Requests\SmartList\UpdateSmartListRequest;
use App\Http\Resources\SmartListResource;
use App\Http\Resources\SmartListItemResource;
use App\Models\SmartList;
use App\Models\SmartListItem;
use App\Services\SmartList\SmartListService;
use App\Traits\ApiJsonTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmartListController extends Controller
{
    use ApiJsonTrait;
    public function __construct(
        private readonly SmartListService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        $perPage = $request['perPage'];

        $lists = $this->service->getUserLists(
            $request->user(),
            (int) $perPage
        );


        if ($lists->isEmpty()) {
            return $this->errorApiTrait("failed to index Smart List", 404);
        }
        return $this->successApiTrait(" Smart List retrieved successfully", SmartListResource::collection($lists), 200);
    }

    public function store(
        StoreSmartListRequest $request
    ): JsonResponse {
        $smartList = $this->service->create(
            $request->user(),
            $request->validated()
        );


        if ($smartList->isEmpty()) {
            return $this->errorApiTrait("failed to create Smart List", 404);
        }
        return $this->successApiTrait("Smart list created successfully", SmartListResource::collection($smartList), 200);
    }

    public function show(
        Request $request,
        SmartList $smartList
    ): JsonResponse {
        $this->ensureOwnership($request, $smartList);

        $smartList->load([
            'items.product',
        ]);

        if ($smartList->isEmpty()) {
            return $this->errorApiTrait("failed to show Smart List", 404);
        }
        return $this->successApiTrait(" Smart List retrieved successfully", SmartListResource::collection($smartList), 200);
    }

    public function update(UpdateSmartListRequest $request,   SmartList $smartList): JsonResponse
    {
        $this->ensureOwnership($request, $smartList);

        $smartList = $this->service->update(
            $smartList,
            $request->validated()
        );

        if ($smartList->isEmpty()) {
            return $this->errorApiTrait("failed to update Smart List", 404);
        }
        return $this->successApiTrait(" Smart List Updated successfully", SmartListResource::collection($smartList), 200);
    }

    public function destroy(
        Request $request,
        SmartList $smartList
    ): JsonResponse {
        $this->ensureOwnership($request, $smartList);

        $this->service->delete($smartList);

        if ($smartList->isEmpty()) {
            return $this->errorApiTrait("failed to destroy Smart List", 404);
        }
        return $this->successApiTrait(" Smart List Deleted successfully", SmartListResource::collection($smartList), 200);
    }







    private function ensureOwnership(Request $request, SmartList $smartList): void
    {
        abort_unless(
            $smartList->user_id === $request->user()->id,
            403
        );
    }
}
