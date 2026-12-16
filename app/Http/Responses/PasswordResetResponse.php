<?php

namespace App\Http\Responses;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Laravel\Fortify\Http\Responses\PasswordResetResponse as FortifyPasswordResetResponse;

class PasswordResetResponse extends FortifyPasswordResetResponse
{
    public function toResponse($request): JsonResponse|RedirectResponse
    {
        return $request->wantsJson()
            ? new JsonResponse(['message' => trans($this->status)])
            : redirect()->route('login.show')->with('status', trans($this->status));
    }
}
