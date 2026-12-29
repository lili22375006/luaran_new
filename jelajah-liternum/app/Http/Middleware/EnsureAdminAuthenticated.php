<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login')->with('toast', [
                'type' => 'amber',
                'message' => 'Silakan masuk sebagai Admin terlebih dahulu.',
            ]);
        }

        view()->share('activeAdmin', Auth::user());

        return $next($request);
    }
}
