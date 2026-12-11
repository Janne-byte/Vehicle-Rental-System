<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends customers who haven't completed their rental profile (step two of
 * registration) to the profile page. Other roles pass straight through.
 */
class EnsureCustomerProfileComplete
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user?->isCustomer() && $user->customer()->doesntExist()) {
            Inertia::flash('toast', [
                'type' => 'info',
                'message' => 'Please complete your profile so we can verify your ID and licence.',
            ]);

            return redirect()->route('customer.profile.edit');
        }

        return $next($request);
    }
}
