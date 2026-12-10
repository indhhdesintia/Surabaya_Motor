<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PermissionMiddleware
{
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $requiredPermissions = collect($permissions)
            ->flatMap(fn (string $perm) => explode(',', $perm))
            ->map(fn (string $perm) => trim($perm))
            ->filter()
            ->all();

        foreach ($requiredPermissions as $permission) {
            if (! $user->hasPermission($permission)) {
                abort(403, 'Akses ditolak. Anda tidak memiliki izin untuk aksi ini.');
            }
        }

        return $next($request);
    }
}