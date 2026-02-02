<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveSubscription
{
    /**
     * Handle an incoming request.
     *
     * This is the Guard. It does one thing:
     * - Check subscription status
     * - Block if not active/trial
     *
     * No popups. No toasts. No explanations.
     * No "contact sales". No upsell.
     * Just a redirect to /subscription/expired.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // No user = no access
        if (!$user) {
            return redirect()->route('login');
        }

        // No subscription = no access
        $subscription = $user->subscription;
        if (!$subscription) {
            return redirect()->route('subscription.expired');
        }

        // Check if trial has ended but status not yet updated
        if ($subscription->isTrial() && $subscription->trialHasEnded()) {
            $subscription->expire();
        }

        // The only question that matters: do you have access?
        if (!$subscription->hasAccess()) {
            return redirect()->route('subscription.expired');
        }

        return $next($request);
    }
}
