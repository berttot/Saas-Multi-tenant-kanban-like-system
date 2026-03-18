<?php

namespace App\Services;

use App\Jobs\ProvisionTenantJob;
use App\Models\Organization;

class TenantProvisioner
{
    public function provision(Organization $organization): void
    {
        ProvisionTenantJob::dispatch($organization->id);
    }
}