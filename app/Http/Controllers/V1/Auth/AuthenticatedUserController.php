<?php

declare(strict_types=1);

namespace App\Http\Controllers\V1\Auth;

use App\Http\Resources\User\UserResource;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class AuthenticatedUserController
{
    private User $user;
    public function __construct(
        #[CurrentUser] User $user,
    )
    {
        $this->user = $user->load('roles');
    }

    public function __invoke(Request $request): Response
    {
        return new JsonResponse(
            data: new UserResource($this->user),
            status: Response::HTTP_OK
        );
    }

}
