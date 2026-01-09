<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tenant;
use App\Services\TenantManager;
use Illuminate\Support\Facades\Log;

class IdentifyTenant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('IdentifyTenant: start');

        // 1️⃣ Get host
        $host = $request->getHost();
        Log::info('IdentifyTenant: host detected', [
            'host' => $host,
        ]);

        // 2️⃣ Resolve tenant
        if ($host === '127.0.0.1' || $host === 'localhost') {
            Log::info('IdentifyTenant: localhost detected, using first tenant');
            $tenant = Tenant::first();
        } else {
            $subdomain = explode('.', $host)[0];

            Log::info('IdentifyTenant: resolving tenant by subdomain', [
                'subdomain' => $subdomain,
            ]);

            $tenant = Tenant::where('subdomain', $subdomain)->first();
        }

        // 3️⃣ Handle missing tenant
        if (!$tenant) {
            if ($request->is('api/tenant/store')) {
                
                return $next($request);
            }

            Log::error('IdentifyTenant: tenant not found', [
                'host' => $host,
            ]);

            abort(404, 'Tenant not found');
        }

        // 4️⃣ Tenant resolved
        Log::info('IdentifyTenant: tenant resolved', [
            'tenant_id'   => $tenant->id,
            'subdomain'   => $tenant->subdomain,
            'database'    => $tenant->db_name ?? null,
        ]);

        // 5️⃣ Connect tenant DB
        TenantManager::connect($tenant);

        Log::info('IdentifyTenant: tenant connection established');

        return $next($request);
    }
}
