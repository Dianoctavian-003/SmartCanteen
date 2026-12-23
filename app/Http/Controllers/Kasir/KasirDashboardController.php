<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Support\Carbon;

class KasirDashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        $paidToday = Order::whereDate('created_at', $today)->where('is_paid', true);
        $todayTotal = (int) (clone $paidToday)->sum('total');
        $todayCount = (clone $paidToday)->count();

        $yesterdayTotal = (int) Order::whereDate('created_at', $today->copy()->subDay())
            ->where('is_paid', true)->sum('total');

        $growth = $yesterdayTotal > 0
            ? round((($todayTotal - $yesterdayTotal) / $yesterdayTotal) * 100, 1)
            : 0;

        $activeTenants = Order::whereDate('created_at', $today)->where('is_paid', true)
            ->distinct('tenant_id')->count('tenant_id');

        $average = $todayCount > 0 ? (int) round($todayTotal / $todayCount) : 0;

        $chart = [];
        $maxDay = 1;
        for ($i = 6; $i >= 0; $i--) {
            $day = $today->copy()->subDays($i);
            $sum = (int) Order::whereDate('created_at', $day)->where('is_paid', true)->sum('total');
            $maxDay = max($maxDay, $sum);
            $chart[] = [
                'label'   => ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'][$day->dayOfWeekIso - 1],
                'value'   => $sum,
                'isToday' => $i === 0,
            ];
        }
        foreach ($chart as &$c) {
            $c['pct'] = (int) round(($c['value'] / $maxDay) * 100);
        }
        unset($c);

        $topTenant = Tenant::select('tenants.*')
            ->selectRaw('(select coalesce(sum(total),0) from orders where orders.tenant_id = tenants.id and is_paid = 1 and date(created_at) = ?) as today_total', [$today->toDateString()])
            ->selectRaw('(select count(*) from orders where orders.tenant_id = tenants.id and is_paid = 1 and date(created_at) = ?) as today_count', [$today->toDateString()])
            ->orderByDesc('today_total')
            ->first();

        $stats = compact('todayTotal', 'todayCount', 'activeTenants', 'average', 'growth');

        return view('kasir.dashboard', compact('stats', 'chart', 'topTenant'));
    }
}
