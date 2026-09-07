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
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmartListController extends Controller
{
    public function __construct(
        private readonly SmartListService $service
    ) {}

    public function index(Request $request): JsonResponse
    {
        $lists = $this->service->getUserLists(
            $request->user()
        );

        return response()->json([
            'status' => true,
            'message' => 'Smart lists retrieved successfully.',
            'data' => SmartListResource::collection($lists),
        ]);
    }

    public function store(
        StoreSmartListRequest $request
    ): JsonResponse {
        $smartList = $this->service->create(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'status' => true,
            'message' => 'Smart list created successfully.',
            'data' => new SmartListResource($smartList),
        ], 201);
    }

    public function show(
        Request $request,
        SmartList $smartList
    ): JsonResponse {
        $this->ensureOwnership($request, $smartList);

        $smartList->load([
            'items.product',
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Smart list retrieved successfully.',
            'data' => new SmartListResource($smartList),
        ]);
    }

    public function update(  UpdateSmartListRequest $request,   SmartList $smartList): JsonResponse {
        $this->ensureOwnership($request, $smartList);

        $smartList = $this->service->update(
            $smartList,
            $request->validated()
        );

        return response()->json([
            'status' => true,
            'message' => 'Smart list updated successfully.',
            'data' => new SmartListResource($smartList),
        ]);
    }

    public function destroy(
        Request $request,
        SmartList $smartList
    ): JsonResponse {
        $this->ensureOwnership($request, $smartList);

        $this->service->delete($smartList);

        return response()->json([
            'status' => true,
            'message' => 'Smart list deleted successfully.',
        ]);
    }







    private function ensureOwnership(Request $request, SmartList $smartList): void
    {
        abort_unless(
            $smartList->user_id === $request->user()->id,
            404
        );
    }

    private function ensureItemBelongsToList(
        SmartList $smartList,
        SmartListItem $item
    ): void {
        abort_unless(
            $item->smart_list_id === $smartList->id,
            404
        );
    }
}
