<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route($role === 'owner' ? 'owner.login' : 'login');
        }

        if ($user->role !== $role) {
            // Send people to their own portal instead of a dead end.
            return redirect()->route($user->isOwner() ? 'owner.dashboard' : 'tenant.dashboard')
                ->with('error', 'That page is not part of your portal.');
        }

        return $next($request);
    }
}
