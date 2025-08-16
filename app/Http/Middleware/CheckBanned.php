<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckBanned
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->banned_until && now()->lessThan(auth()->user()->banned_until)) {
            $banned_days = now()->diffInDays(auth()->user()->banned_until);
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            // TODO: dibuat config env
            if ($banned_days > 14) {
                $message = 'Sedang diblock.';
            } else {
                if ($banned_days == 0) $banned_days = 1;
                $message = 'Akun Anda di blok sampai dengan '.$banned_days.' hari. '.'Silahkan hubungi Administrator';
            }

            $notif = [
                'alert-type' => 'error',
                'message' => $message
            ];

            return redirect()->route('login')->with($notif);
        }
        return $next($request);
    }
}
