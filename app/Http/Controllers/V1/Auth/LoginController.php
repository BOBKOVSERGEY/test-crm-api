<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\Auth;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\NewAccessToken;
use Symfony\Component\HttpFoundation\Response;

final class LoginController
{
    /**
     * @throws ValidationException
     */
    public function __invoke(LoginRequest $request): JsonResponse
    {
        $request->authenticate();

        /** @var NewAccessToken $token */
        $token = $request->user()->createToken('Api Token');

        $user = $request->user()->load('roles');

        return new JsonResponse(
            data: [
                'token' => $token->plainTextToken,
                'user' => new UserResource($user),
            ],
            status: Response::HTTP_OK
        );
    }
}
