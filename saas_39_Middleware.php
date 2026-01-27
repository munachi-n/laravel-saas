<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class TenantMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        
        if ($user && $user->tenant_id) {
            $tenant = $user->tenant;
            if ($tenant) {
                config(['app.tenant' => $tenant]);
            }
        }

        return $next($request);
    }
}
