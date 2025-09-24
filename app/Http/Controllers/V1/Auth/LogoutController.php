<?php

namespace App\Http\Controllers\V1\Auth;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class LogoutController
{
    public function __invoke(Request $request): JsonResponse
    {

        // $request->session()->invalidate();
        // $request->session()->regenerateToken();
        $request->user()->currentAccessToken()->delete();
        return response()->json(
            ['success' => true],
            201
        );

    }
}
