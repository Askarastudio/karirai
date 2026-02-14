<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Mews\Purifier\Facades\Purifier;

class SanitizeInput
{
    /**
     * Handle an incoming request and sanitize all input data
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        $input = $request->all();
        
        $excludedFields = ['email', 'password', 'password_confirmation'];
        
        // Check if this is an admin route
        $isAdminRoute = $request->is('api/v1/admin/*') || $request->is('api/admin/*');
        
        array_walk_recursive($input, function (&$value, $key) use ($excludedFields, $isAdminRoute) {
            if (is_string($value) && !in_array($key, $excludedFields)) {
                if ($isAdminRoute) {
                    // For admin routes, just strip dangerous tags but keep the text clean
                    $value = strip_tags($value);
                } else {
                    // For public routes, use HTML Purifier
                    $value = Purifier::clean($value);
                }
            }
        });
        
        $request->merge($input);
        
        return $next($request);
    }
}
