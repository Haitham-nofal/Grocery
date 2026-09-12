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

    public function toggleSmartItemList(StoreSmartListItemRequest $request,SmartList $smartList): JsonResponse {
        $this->ensureOwnership($request, $smartList);
        $item = $smartList->items()
            ->where('product_id', $request->product_id)
            ->first();
            // if($smartList->id !== $request->id){}
 
        

        if ($item) {
            $item->delete();

            return  $this->success(["Product removed from smart list successfully.",new SmartListItemResource($item)],200);
        }

        $item = $smartList->items()->create([
            'product_id' => $request->product_id,
            'quantity' => $request->quantity ?? 1,
        ]);


        if (!$smartList) {
            return $this->error("Failed To Add This Item To Smart List", 404);
        }
        return $this->success(["Product added to smart list successfully",new  SmartListItemResource($smartList)], 200);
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
