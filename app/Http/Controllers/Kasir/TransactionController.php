<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $today = Carbon::today();
        $search = trim($request->query('q', ''));

        $base = Order::with('tenant')
            ->where('is_paid', true)
            ->whereDate('created_at', $today)
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('code', 'like', "%{$search}%")
                        ->orWhereHas('tenant', fn ($t) => $t->where('name', 'like', "%{$search}%"));
                });
            });

        $todayTotal = (int) (clone $base)->sum('total');
        $todayCount = (clone $base)->count();

        $transactions = $base->latest()->paginate(10)->withQueryString();

        return view('kasir.transactions', compact('transactions', 'search', 'todayTotal', 'todayCount'));
    }

    public function show(Order $order)
    {
        $order->load('items', 'tenant');

        return view('kasir.transaction-detail', compact('order'));
    }
}
