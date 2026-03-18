<?php

namespace App\Jobs;

use App\Mail\TenantOnboardingMail;
use App\Models\Organization;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Stancl\Tenancy\Database\Models\Domain;
use Stancl\Tenancy\Database\Models\Tenant;

class ProvisionTenantJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $organizationId)
    {
    }

    public function handle(): void
    {
        $org = Organization::query()->findOrFail($this->organizationId);

        $slug = Str::slug($org->organization_name);
        $dbName = "{$slug}_nsync_db";
        $fullDomain = "{$slug}.localhost";

        $tenant = Tenant::create([
            'id' => (string) Str::uuid(),
            'data' => [
                'db_name' => $dbName,
                'plan' => $org->plan,
                'branding' => $org->branding,
            ],
        ]);

        Domain::create([
            'domain' => $fullDomain,
            'tenant_id' => $tenant->id,
        ]);

        tenancy()->initialize($tenant);

        $password = Str::password(16);

        $admin = \App\Models\User::query()->create([
            'name' => $org->tenant_admin_name,
            'email' => $org->tenant_admin_email,
            'password' => bcrypt($password),
        ]);

        if (method_exists($admin, 'assignRole')) {
            $admin->assignRole('Admin');
        }

        tenancy()->end();

        $org->update([
            'tenant_id' => $tenant->id,
            'domain' => $fullDomain,
            'status' => 'approved',
            'start_date' => now(),
        ]);

        Mail::to($org->tenant_admin_email)->queue(
            new TenantOnboardingMail(
                tenantUrl: "http://{$fullDomain}",
                email: $org->tenant_admin_email,
                password: $password,
            )
        );
    }
}
