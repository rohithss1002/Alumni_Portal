<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Institution;

class ResolveTenant
{
    public function handle(Request $request, Closure $next)
    {
        $host = $request->getHost(); // e.g. alumni.local or alumni.myapp.test
        $parts = explode('.', $host);
        $subdomain = $parts[0] ?? null;

        if ($subdomain) {
            $tenant = Institution::where('subdomain', $subdomain)->first();
            if ($tenant) {
                // store tenant globally
                app()->instance('tenant', $tenant);
                config(['tenant' => $tenant->toArray()]);
            }
        }

        return $next($request);
    }
}
