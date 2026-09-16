<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SmartList\StoreSmartListItemRequest;
use App\Http\Resources\SmartListItemResource;
use App\Models\SmartList;
use App\Services\SmartList\SmartListService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmartItemController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly SmartListService $service
    ) {}

    public function toggleSmartItemList(StoreSmartListItemRequest $request, SmartList $smartList): JsonResponse
    {
        //  $this->ensureOwnership($request, $smartList);
        $item = $smartList->items()
            ->where('product_id', $request->product_id)
            ->first();
        // if($smartList->id !== $request->id){}

        if ($item) {
            $item->delete();

            return $this->success(new SmartListItemResource($item), 'Product removed from smart list successfully.');
        }

        $item = $smartList->items()->create([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity ?? 1,
        ]);

        if ($item->isEmpty()) {
            return $this->error(
                'No  products found.',
                404
            );
        }

        return $this->success(new SmartListItemResource($item), 'Product added to smart list successfully.');

    }

    private function ensureOwnership(
        Request $request,
        SmartList $smartList
    ): void {
        abort_unless(
            $smartList->user_id === $request->user()->id,
            403
        );
    }
}
