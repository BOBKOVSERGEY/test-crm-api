<?php

namespace App\Http\Controllers\V1\Orders;

use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;
use  Symfony\Component\HttpFoundation\Response;

final class IndexController
{
    public function __invoke(Request $request): Response
    {
        // Базовый билд фильтрации (только where/filters, без with/sort/paginate)
        $buildBaseQuery = function () {
            return QueryBuilder::for(Order::class)
                ->allowedFilters([
                    AllowedFilter::exact('status'),
                    AllowedFilter::callback('date_from', fn($q, $value) => $q->whereDate('created_at', '>=', $value)
                    ),
                    AllowedFilter::callback('date_to', fn($q, $value) => $q->whereDate('created_at', '<=', $value)
                    ),
                    AllowedFilter::callback('search', function ($q, $value) {
                        $q->whereHas('customer', function ($q) use ($value) {
                            $q->where('fullname', 'like', "%{$value}%")
                                ->orWhere('company', 'like', "%{$value}%")
                                ->orWhere('phone', 'like', "%{$value}%");
                        })->orWhereHas('products', function ($q) use ($value) {
                            $q->where('name', 'like', "%{$value}%");
                        });
                    }),
                ]);
        };

        // Получаем список заказов с пагинацией
        $orders = $buildBaseQuery()
            ->with(['customer', 'products'])
            ->defaultSort('-created_at')
            ->paginate();

        // Получаем статистику (группировка по статусам)
        $statsData = $buildBaseQuery()
            ->selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $stats = [
            'total' => array_sum($statsData),
            'new' => $statsData['new'] ?? 0,
            'in_progress' => $statsData['in_progress'] ?? 0,
            'done' => $statsData['done'] ?? 0,
        ];

        return OrderResource::collection($orders)
            ->additional(['stats' => $stats])
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }
}
