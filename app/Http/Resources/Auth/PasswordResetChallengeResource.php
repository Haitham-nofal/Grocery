<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PasswordResetChallengeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'challenge_id' => is_array($this->resource) ? $this->resource['challenge_id'] : $this->getKey(),
            'channel' => is_array($this->resource) ? $this->resource['channel'] : $this->channel,
            'destination' => is_array($this->resource) ? $this->resource['destination'] : $this->destination,
            'expires_at' => is_array($this->resource) ? $this->resource['expires_at'] : $this->expires_at?->toIso8601String(),
        ];
    }
}
