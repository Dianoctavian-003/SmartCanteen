<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Support\Cart;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function qris()
    {
        if (Cart::count() === 0) {
            return redirect()->route('home');
        }

        return view('buyer.qris', [
            'total' => Cart::total(),
        ]);
    }

    public function pay()
    {
        $tenant = Cart::tenant();
        if (! $tenant || Cart::count() === 0) {
            return redirect()->route('home');
        }

        $order = DB::transaction(function () use ($tenant) {
            $order = Order::create([
                'code'           => Order::generateCode($tenant),
                'tenant_id'      => $tenant->id,
                'table_number'   => session('table_number', '12'),
                'status'         => 'new',
                'payment_method' => 'QRIS',
                'is_paid'        => true,
                'subtotal'       => Cart::subtotal(),
                'service_fee'    => Cart::serviceFee(),
                'total'          => Cart::total(),
            ]);

            foreach (Cart::items() as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id'  => $item['menu_id'],
                    'name'     => $item['name'],
                    'price'    => $item['price'],
                    'qty'      => $item['qty'],
                    'note'     => $item['note'] ?? null,
                ]);
            }

            return $order;
        });

        Cart::clear();

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order)
    {
        $order->load('items', 'tenant');

        return view('buyer.success', compact('order'));
    }
}
