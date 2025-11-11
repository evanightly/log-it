<?php

namespace App\Http\Responses;

use App\Support\RoleEnum;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract {
    /**
     * @param  Request  $request
     */
    public function toResponse($request): RedirectResponse {
        $defaultRedirect = route('dashboard');

        if (!$request instanceof Request) {
            return redirect()->intended($defaultRedirect);
        }

        $user = $request->user();
        $role = $user !== null ? RoleEnum::tryFrom((string) $user->role) : null;

        if ($role === RoleEnum::Employee) {
            $defaultRedirect = route('logbooks.create');
        }

        return redirect()->intended($defaultRedirect);
    }
}
