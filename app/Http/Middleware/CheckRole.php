<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user || !in_array($user->role, $roles)) {
            return response()->json([
                "success" => false,
                "status" => 403,
                "error" => "Unauthorized Access",
                "message" => "You do not have the required permissions/role to perform this action."
            ], 403);
        }

        return $next($request);
    }
}