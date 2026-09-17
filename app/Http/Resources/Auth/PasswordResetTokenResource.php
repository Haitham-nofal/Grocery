<?php

namespace App\Http\Resources\Auth;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PasswordResetTokenResource extends JsonResource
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
            'reset_token' => is_array($this->resource) ? $this->resource['reset_token'] : $this->reset_token,
        ];
    }
}
