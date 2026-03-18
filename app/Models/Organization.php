<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $fillable = [
        'tenant_id',
        'organization_name',
        'address',
        'requested_domain',
        'domain',
        'tenant_admin_name',
        'tenant_admin_email',
        'plan',
        'start_date',
        'due_date',
        'status',
        'approved_at',
        'approved_by',
        'branding',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
        'approved_at' => 'datetime',
        'branding' => 'array',
    ];
}

