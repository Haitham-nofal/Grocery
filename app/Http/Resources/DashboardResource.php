<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DashboardResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'track_order' => $this['track_order'],

            'loyalty_points' => $this['loyalty_points'],

            'average_order_total' => $this['average_order_total'],

            'last_order' => [
                'total' => $this['last_order']['total'],
                'total_items' => $this['last_order']['totalItems'],
                'last_purchase' => $this['last_order']['last_purchase'],
            ],

            'delivery_time' => $this['delivery_time'],

            'monthly_spend' => $this['monthly_spend'],

            'monthly_orders' => $this['monthly_orders'],

            'total_saving' => $this['total_saving'],

            'average_order_value' => $this['average_order_value'],

            'category_purchase_percentage' =>
                $this['category_purchase_percentage'],

            'top_purchases' => $this['top_purchases'],

            'recent_orders' => $this['recent_orders'],
        ];
    }
}