<?php

namespace App\Http\Resources\User;

use App\Http\Resources\Date\DateResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property-read User $resource */
class UserResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'details' => [
                'name' => $this->resource->name,
                'email' => [
                    'address' => $this->resource->email,
                    'verified' => $this->resource->hasVerifiedEmail(),
                ],
                'created' => new DateResource(
                    resource: $this->resource->created_at,
                ),
            ],
            'roles' => $this->roles->pluck('name'),
        ];
    }
}
