<?php

namespace App\Http\Requests\Order;

use App\Enums\Product\Unit;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRequest extends FormRequest
{

    /** @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'fullname' => [
                'required',
                'string',
                'max:255'
            ],
            'phone'    => [
                'required',
                'string',
                'max:50'
            ],
            'email'    => [
                'nullable',
                'email'
            ],
            'inn'      => [
                'nullable',
                'string',
                'max:20'
            ],
            'company'  => [
                'nullable',
                'string',
                'max:255'
            ],
            'address'  => [
                'nullable',
                'string',
                'max:255'
            ],

            'products'             => [
                'required',
                'array',
                'min:1'
            ],
            'products.*.name'      => [
                'required',
                'string',
                'max:255'
            ],
            'products.*.quantity'  => [
                'required',
                'numeric',
                'min:0.01'
            ],
            'products.*.unit'      => [
                'required',
                Rule::enum(
                    type: Unit::class,
                ),
            ],
        ];
    }
}
