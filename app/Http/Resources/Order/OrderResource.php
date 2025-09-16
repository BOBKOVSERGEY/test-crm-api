<?php

namespace App\Http\Resources\Order;

use App\Http\Resources\Customer\CustomerResource;
use App\Http\Resources\Date\DateResource;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @property-read Order $resource */
final class OrderResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->resource->id,
            'status'     => $this->resource->status,
            'created_at' => new DateResource(
                resource: $this->resource->created_at,
            ),
            'customer' => new CustomerResource(
                resource: $this->whenLoaded(
                    relationship: 'customer',
                )
            ),
            'products' => ProductResource::collection(
                resource: $this->whenLoaded(
                    relationship: 'products',
                )
            )
        ];
    }
}
