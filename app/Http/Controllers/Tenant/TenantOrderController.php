<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class TenantOrderController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;

        $orders = $tenant->orders()
            ->whereIn('status', ['new', 'preparing', 'ready'])
            ->with('items')
            ->latest()
            ->get();

        return view('tenant.orders', compact('tenant', 'orders'));
    }

    public function show(Order $order)
    {
        $this->authorizeOrder($order);
        $order->load('items', 'tenant');

        return view('tenant.order-detail', compact('order'));
    }

    public function accept(Order $order)
    {
        $this->authorizeOrder($order);
        $order->update(['status' => 'preparing']);

        return redirect()->route('tenant.orders')
            ->with('toast', ['icon' => 'success', 'title' => 'Pesanan #' . $order->code . ' diterima']);
    }

    public function reject(Order $order)
    {
        $this->authorizeOrder($order);
        $order->update(['status' => 'rejected']);

        return redirect()->route('tenant.orders')
            ->with('toast', ['icon' => 'info', 'title' => 'Pesanan #' . $order->code . ' ditolak']);
    }

    public function ready(Order $order)
    {
        $this->authorizeOrder($order);
        $order->update(['status' => 'ready']);

        return back()->with('toast', ['icon' => 'success', 'title' => 'Pesanan #' . $order->code . ' siap diambil']);
    }

    public function complete(Order $order)
    {
        $this->authorizeOrder($order);
        $order->update(['status' => 'done']);

        return back()->with('toast', ['icon' => 'success', 'title' => 'Pesanan #' . $order->code . ' selesai']);
    }

    private function authorizeOrder(Order $order): void
    {
        abort_unless($order->tenant_id === Auth::user()->tenant_id, 403);
    }
}
