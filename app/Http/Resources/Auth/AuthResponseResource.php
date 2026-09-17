<?php

namespace App\Http\Resources\Auth;

use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthResponseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = [
            'token' => $this->resource['token'] ?? (is_object($this->resource) && property_exists($this->resource, 'plainTextToken') ? $this->resource->plainTextToken : null),
            'token_type' => $this->resource['token_type'] ?? 'Bearer',
        ];

        if (isset($this->resource['mfa_required'])) {
            $data['mfa_required'] = (bool) $this->resource['mfa_required'];
        }

        if (isset($this->resource['user']) && $this->resource['user'] !== null) {
            $data['user'] = new UserResource($this->resource['user']);
        }

        return $data;
    }
}
