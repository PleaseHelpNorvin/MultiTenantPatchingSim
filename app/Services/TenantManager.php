<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TenantManager
{
    public static function connect(Tenant $tenant): void
    {
        Log::info('TenantManager hit');

        
        $path = database_path('tenants/' . $tenant->db_name);

        // ensure directory exists
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0755, true);
        }

        // create sqlite file if missing
        if (!file_exists($path)) {
            touch($path);
        }

        Config::set('database.connections.tenant.database', $path);

        DB::purge('tenant');
        DB::reconnect('tenant');
        DB::setDefaultConnection('tenant');
    }
}
