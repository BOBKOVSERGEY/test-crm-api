<?php

namespace App\Models;

use App\Enums\Product\Unit;
use Database\Factories\OrderProductFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderProduct extends Model
{
    /** @use HasFactory<OrderProductFactory> */
    use HasFactory;
    use HasUlids;

    protected $fillable = [
        'order_id',
        'name',
        'quantity',
        'unit',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(
            related: Order::class,
            foreignKey: 'order_id',
        );
    }

    public function unitRu(): Attribute
    {
        return new Attribute(
            get: fn() => match($this->unit) {
                Unit::Pieces->value => 'шт.',
                Unit::Sets->value => 'комплекты',
                default             => $this->unit,
            }
        );
    }
}
