<?php

namespace App\Services\SmartList;

use App\Models\SmartList;
use App\Models\SmartListItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SmartListService
{
    public function getUserLists(
        User $user,
        int $perPage = 5
    ) {
        return $user->smartLists()
            ->with([
                'items.product',
            ])
            ->withCount('items')
            ->latest()
            ->paginate($perPage);
    }

    public function create(
        User $user,
        array $data
    ): SmartList {
        return $user->smartLists()->create([
            'name' => $data['name'],
        ]);
    }

    public function update(
        SmartList $smartList,
        array $data
    ): SmartList {
        $smartList->update([
            'name' => $data['name'],
        ]);

        return $smartList->refresh();
    }

    public function delete(
        SmartList $smartList
    ): void {
        $smartList->delete();
    }

    public function addItem(
        SmartList $smartList,
        int $productId,
        int $quantity
    ): SmartListItem {
        return DB::transaction(function () use (
            $smartList,
            $productId,
            $quantity
        ) {
            $item = $smartList->items()->firstOrCreate(
                [
                    'product_id' => $productId,
                ],
                [
                    'quantity' => $quantity,
                ]
            );

            if (! $item->wasRecentlyCreated) {
                $item->increment('quantity', $quantity);
                $item->refresh();
            }

            return $item->load('product');
        });
    }

    public function updateItem(
        SmartListItem $item,
        int $quantity
    ): SmartListItem {
        $item->update([
            'quantity' => $quantity,
        ]);

        return $item->refresh()->load('product');
    }

    public function deleteItem(
        SmartListItem $item
    ): void {
        $item->delete();
    }
}
