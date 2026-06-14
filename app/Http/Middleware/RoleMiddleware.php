<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        $user = Auth::user();

        if ($user == null) {
            abort(403);
        }

        $userRoles = $user->roles;
        $hasRole = false;

        foreach ($userRoles as $userRole) {
            if ($userRole->name == $role) {
                $hasRole = true;
                break;
            }
        }

        if ($hasRole == false) {
            abort(403);
        }

        return $next($request);
    }
}