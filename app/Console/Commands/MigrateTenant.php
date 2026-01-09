<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use App\Models\Tenant;
use App\Services\TenantManager;

class MigrateTenant extends Command
{
    
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tenant:migrate {tenant_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run migrations for a specific tenant';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $tenant = Tenant::find($this->argument('tenant_id'));

        if (! $tenant) {
            $this->error('Tenant not found');
            return;
        }

        // 🔗 connect dynamically
        TenantManager::connect($tenant);

        // 🚀 run tenant migrations
        Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenant',
            '--force' => true,
        ]);

        $this->info("Tenant {$tenant->name} migrated successfully!");
    }
}
