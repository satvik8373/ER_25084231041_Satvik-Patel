<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSessionAuthenticated
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $userId = (int) $request->session()->get('auth_user_id', 0);

        if ($userId <= 0) {
            return redirect()
                ->route('auth.login')
                ->with('error', 'Please log in to access the task manager.');
        }

        $user = User::find($userId);

        if (! $user) {
            $request->session()->forget(['auth_user_id', 'auth_user_name']);
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('auth.login')
                ->with('error', 'Your session is no longer valid. Please log in again.');
        }

        $request->attributes->set('auth_user', $user);

        return $next($request);
    }
}
