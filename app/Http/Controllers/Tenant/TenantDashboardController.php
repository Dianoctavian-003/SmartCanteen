<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class TenantDashboardController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;

        $today = $tenant->orders()->whereDate('created_at', Carbon::today())->where('is_paid', true);

        $stats = [
            'revenue'   => (int) (clone $today)->sum('total'),
            'orders'    => (clone $today)->count(),
            'pending'   => $tenant->orders()->where('status', 'new')->count(),
            'menus'     => $tenant->menus()->where('is_available', true)->count(),
        ];

        $pendingOrders = $tenant->orders()
            ->where('status', 'new')
            ->with('items')
            ->latest()
            ->take(5)
            ->get();

        return view('tenant.dashboard', compact('tenant', 'stats', 'pendingOrders'));
    }

    public function toggleStatus()
    {
        $tenant = Auth::user()->tenant;
        $tenant->update(['is_open' => ! $tenant->is_open]);

        return back()->with('toast', [
            'icon'  => $tenant->is_open ? 'success' : 'info',
            'title' => $tenant->is_open ? 'Toko sekarang Buka' : 'Toko sekarang Tutup',
        ]);
    }
}
