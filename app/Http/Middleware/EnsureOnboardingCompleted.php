<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOnboardingCompleted
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Only students undergo onboarding
            if ($user->role === 'student' && !$user->onboarding_completed) {
                // If they are attempting to access onboarding, let them pass
                if ($request->routeIs('onboarding') || $request->routeIs('onboarding.submit') || $request->routeIs('onboarding.generate-questions')) {
                    return $next($request);
                }
                return redirect()->route('onboarding');
            }

            // If onboarding is already completed, prevent them from going back to onboarding
            if ($user->onboarding_completed && ($request->routeIs('onboarding') || $request->routeIs('onboarding.submit'))) {
                return redirect()->route('dashboard');
            }
        }

        return $next($request);
    }
}
