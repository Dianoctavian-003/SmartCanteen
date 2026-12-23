<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $paidToday = Order::whereDate('created_at', $today)->where('is_paid', true);
        $total = (int) (clone $paidToday)->sum('total');
        $count = (clone $paidToday)->count();
        $qris = (int) (clone $paidToday)->where('payment_method', 'QRIS')->sum('total');
        $cash = (int) (clone $paidToday)->where('payment_method', 'Tunai')->sum('total');

        $perTenant = Tenant::select('tenants.*')
            ->selectRaw('(select coalesce(sum(total),0) from orders where orders.tenant_id = tenants.id and is_paid = 1 and date(created_at) = ?) as revenue', [$today->toDateString()])
            ->selectRaw('(select count(*) from orders where orders.tenant_id = tenants.id and is_paid = 1 and date(created_at) = ?) as trx', [$today->toDateString()])
            ->orderByDesc('revenue')
            ->get()
            ->map(function ($t) use ($total) {
                $t->percent = $total > 0 ? round(($t->revenue / $total) * 100, 1) : 0;
                return $t;
            });

        return view('kasir.report', compact('total', 'count', 'qris', 'cash', 'perTenant'));
    }
}
