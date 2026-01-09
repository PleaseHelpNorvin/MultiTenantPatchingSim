<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tenant;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class TenantController extends Controller
{
    // List all tenants
    public function index()
    {
        $tenants = Tenant::all();
        return response()->json($tenants);
    }

    // Create a new tenant
    public function store(Request $request)
    {
        Log::info('TenantController@store was called', [
            'request' => $request->all()
        ]);

        $request->validate([
            'name' => 'required|string|unique:tenants,name',
            'subdomain' => 'required|string|unique:tenants,subdomain',
        ]);

        $tenant = Tenant::create([
            'name' => $request->name,
            'subdomain' => $request->subdomain,
            'db_name' => $request->name . '.sqlite',
        ]);

        Log::info("Tenant created with ID {$tenant->id}");

        Artisan::call('tenant:migrate', [
            'tenant_id' => $tenant->id,
        ]);

        return response()->json([
            'message' => 'Tenant created successfully!',
            'tenant' => $tenant,
        ]);
    }


    // Show a tenant
    public function show($id)
    {
        $tenant = Tenant::findOrFail($id);
        return response()->json($tenant);
    }

    // Update a tenant
    public function update(Request $request, $id)
    {
        $tenant = Tenant::findOrFail($id);

        $tenant->update($request->only(['name', 'subdomain', 'db_name']));

        return response()->json([
            'message' => 'Tenant updated successfully!',
            'tenant' => $tenant,
        ]);
    }

    // Delete a tenant
    public function destroy($id)
    {
        $tenant = Tenant::findOrFail($id);
        $tenant->delete();

        return response()->json([
            'message' => 'Tenant deleted successfully!',
        ]);
    }

}
