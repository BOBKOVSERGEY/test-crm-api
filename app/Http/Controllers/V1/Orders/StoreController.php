<?php

namespace App\Http\Controllers\V1\Orders;

use App\Enums\Order\Status;
use App\Http\Requests\Order\StoreRequest;
use App\Http\Resources\Order\OrderResource;
use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Database\DatabaseManager;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\JsonResponse;
use Throwable;

final readonly class StoreController
{
    public function __construct(
        #[CurrentUser]
        private User $user,
        private DatabaseManager $database,
    )
    {}

    /**
     * @throws Throwable
     */
    public function __invoke(StoreRequest $request): JsonResponse
    {
        $data = $request->validated();

        $order = $this->database->transaction(
            callback: function () use ($data) {
                $customer = Customer::query()->firstOrCreate(
                    ['phone' => $data['phone']],
                    [
                        'fullname'   => $data['fullname'],
                        'email'      => $data['email'] ?? null,
                        'inn'        => $data['inn'] ?? null,
                        'company'    => $data['company'] ?? null,
                        'address'    => $data['address'] ?? null,
                        'user_id' => $this->user->id,
                    ]
                );

                $order = Order::query()->create([
                    'customer_id' => $customer->id,
                    'status'      => Status::New,
                ]);

                foreach ($data['products'] as $product) {
                    $order->products()->create([
                        'name'     => $product['name'],
                        'quantity' => $product['quantity'],
                        'unit'     => $product['unit'],
                    ]);
                }

                return $order->load([
                    'customer',
                    'products'
                ]);
            },
            attempts: 3
        );

        return new JsonResponse(
            data: new OrderResource(
                resource: $order
            ),
            status: Response::HTTP_CREATED
        );
    }
}
