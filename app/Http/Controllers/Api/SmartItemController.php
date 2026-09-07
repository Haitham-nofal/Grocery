<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SmartList\StoreSmartListItemRequest;
use App\Http\Requests\SmartList\UpdateSmartListItemRequest;
use App\Http\Resources\SmartListItemResource;
use App\Models\SmartList;
use App\Models\SmartListItem;
use App\Services\SmartList\SmartListService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmartItemController extends Controller
{
    public function __construct(
        private readonly SmartListService $service
    ) {}

    public function store(
        StoreSmartListItemRequest $request,
        SmartList $smartList
    ): JsonResponse {
        $this->ensureOwnership($request, $smartList);
        $item = $smartList->items()
        ->where('product_id', $request->product_id)
        ->first();
        dd($item);
        if(!$item) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found in smart list.',
            ], 404);
        }

        if ($item) {
            $item->delete();

            return response()->json([
                'status' => true,
                'message' => 'Product removed from smart list successfully.',
            ]);
        }

        $item = $smartList->items()->create([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity ?? 1,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Product added to smart list successfully.',
            'data' => new SmartListItemResource($item),
        ], 201);
    }
 
    private function ensureOwnership(
        Request $request,
        SmartList $smartList
    ): void {
        abort_unless(
            $smartList->user_id === $request->user()->id,
            404
        );
    }
}