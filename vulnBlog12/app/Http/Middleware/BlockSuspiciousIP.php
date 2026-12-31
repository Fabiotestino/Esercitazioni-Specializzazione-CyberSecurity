<?php

namespace App\Http\Middleware;

use Closure;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;


class BlockSuspiciousIP
{
    protected $maxAttempts = 5; // Maximum number of requests allowed
    protected $decayMinutes = 1; // Time window in minutes for counting requests
    protected $blockMinutes = 1; // Time in minutes to block the IP after exceeding

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        
        $ip = $request->ip();
        $key = $this->throttleKey($ip);

        if (Cache::has($key . ':blocked')) {
            Session::flash('error', 'Your IP address has been blocked due to suspicious activity.');
            return redirect()->back();
        }
        if (Cache::has($key)) {
            $attempt = Cache::increment($key);
            if ($attempt > $this->maxAttempts) { // Limit to 5 requests
                Cache::put($key . ':blocked', true, $this->blockMinutes * 60); // Block for 1 minute
                log::warning("IP $ip has been blocked for $this->blockMinutes minutes due to suspicious activity.");
                Session::flash('error', 'Your IP address has been blocked due to suspicious activity.');
                return redirect()->back();
            }
        } else {
            Cache::put($key, 1, $this->decayMinutes * 60); 
        }
        return $next($request);
    }

    protected function throttleKey($ip)
    {
        return 'suspicious_ip:' . $ip;
    }
}
