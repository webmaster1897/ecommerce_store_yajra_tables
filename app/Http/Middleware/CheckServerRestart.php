<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class CheckServerRestart
{
    protected static $bootTime;

    public function handle(Request $request, Closure $next): Response
    {
        // Set boot time the very first time the app handles a request after booting up
        if (!self::$bootTime) {
            self::$bootTime = time();
        }

        // Check if session has a record of the last boot time it saw
        if ($request->session()->has('server_boot_time')) {
            $sessionBootTime = $request->session()->get('server_boot_time');

            // If the server boot time in memory is newer than the session's recorded time,
            // it means the server was restarted!
            if ($sessionBootTime !== self::$bootTime) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->route('login')->with('error', 'Server restarted. Please log in again.');
            }
        } else {
            // First time seeing this session, stamp it with the current boot time
            $request->session()->put('server_boot_time', self::$bootTime);
        }

        return $next($request);
    }
}
