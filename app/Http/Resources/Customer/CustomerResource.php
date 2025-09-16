<?php

namespace App\Http\Resources\Customer;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Customer;

/** @property-read Customer $resource */
final class CustomerResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->resource->id,
            'fullname'=> $this->resource->fullname,
            'phone'   => $this->resource->phone,
            'email'   => $this->resource->email,
            'inn'     => $this->resource->inn,
            'company' => $this->resource->company,
            'address' => $this->resource->address,
        ];
    }
}
