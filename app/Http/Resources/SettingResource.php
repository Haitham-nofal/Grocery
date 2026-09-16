<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'language' => $this->language,
            'mode' => $this->mode,
            'order_updated' => $this->order_updated,
            'promotional_email' => $this->promotional_email,
            'nutrition_insights' => $this->nutrition_insights,
            'price_alerts' => $this->price_alerts,
        ];
    }
}
