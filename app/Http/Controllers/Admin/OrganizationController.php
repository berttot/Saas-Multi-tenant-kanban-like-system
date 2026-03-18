<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Services\TenantProvisioner;
use Illuminate\Http\RedirectResponse;

class OrganizationController extends Controller
{
    public function index()
    {
        $organizations = Organization::orderByDesc('created_at')->get();

        return view('admin.organizations.index', compact('organizations'));
    }

    public function approve(Organization $organization, TenantProvisioner $provisioner): RedirectResponse
    {
        if ($organization->status !== 'pending') {
            return back()->with('error', 'Organization is not pending.');
        }

        $provisioner->provision($organization);

        return back()->with('success', 'Tenant provisioning has been queued.');
    }
}
