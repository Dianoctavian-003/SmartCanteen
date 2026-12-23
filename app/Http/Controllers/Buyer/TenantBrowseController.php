<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Tenant;

class TenantBrowseController extends Controller
{
    public function show(Tenant $tenant)
    {
        $tenant->load(['menus' => fn ($q) => $q->where('is_available', true)]);

        return view('buyer.tenant', compact('tenant'));
    }
}
