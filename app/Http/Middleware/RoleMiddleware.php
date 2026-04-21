<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role_id): Response
    {
      logger('🔐 Requested role_id: ' . $role_id);
        logger('👤 User role_id: ' . optional($request->user())->role_id);
        logger('🆔 Authenticated user: ' . json_encode($request->user()));

        if (!$request->user()) {
            return response()->json([
                'message' => 'Unauthorized: No authenticated user.',
                'required_role_id' => $role_id,
                'received_token' => $request->bearerToken(),
            ], 403);
        }

        if ((int) $request->user()->role_id !== (int) $role_id) {
            return response()->json([
                'message' => 'Unauthorized: Role mismatch.',
                'your_role_id' => $request->user()->role_id,
                'required_role_id' => (int) $role_id,
            ], 403);
        }

        return $next($request);
    }
}
