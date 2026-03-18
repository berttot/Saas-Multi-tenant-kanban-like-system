<?php

namespace App\Http\Controllers;

use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrganizationSignupController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'organization_name' => ['required', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:500'],
            'tenant_admin_name' => ['required', 'string', 'max:255'],
            'tenant_admin_email' => ['required', 'email', 'max:255'],
            'plan' => ['required', 'in:free,standard,pro'],
        ]);

        Organization::query()->create([
            ...$data,
            'status' => 'pending',
        ]);

        return redirect()->route('landing')
            ->with('success', 'Thanks for signing up! We will review your organization shortly.');
    }
}

