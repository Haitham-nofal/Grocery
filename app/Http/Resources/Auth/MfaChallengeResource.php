<?php

namespace App\Http\Resources\Auth;

use App\Models\MfaChallenge;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin MfaChallenge
 */
class MfaChallengeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'mfa_required' => true,
            'challenge_id' => is_array($this->resource) ? $this->resource['challenge_id'] : $this->getKey(),
            'expires_at' => is_array($this->resource) ? $this->resource['expires_at'] : $this->expires_at?->toIso8601String(),
        ];
    }
}
