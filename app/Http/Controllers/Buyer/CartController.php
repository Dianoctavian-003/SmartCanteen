<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        return view('buyer.cart', [
            'tenant'      => Cart::tenant(),
            'items'       => Cart::items(),
            'subtotal'    => Cart::subtotal(),
            'serviceFee'  => Cart::serviceFee(),
            'total'       => Cart::total(),
            'tableNumber' => session('table_number', '12'),
        ]);
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'menu_id' => ['required', 'exists:menus,id'],
            'qty'     => ['nullable', 'integer', 'min:1'],
            'note'    => ['nullable', 'string', 'max:255'],
        ]);

        $menu = Menu::findOrFail($data['menu_id']);
        Cart::add($menu, $data['qty'] ?? 1, $data['note'] ?? null);

        if ($request->wantsJson()) {
            return $this->summary(['added' => $menu->name]);
        }

        if ($request->boolean('redirect_cart')) {
            return redirect()->route('cart');
        }

        return back()->with('toast', ['icon' => 'success', 'title' => $menu->name . ' ditambahkan']);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'menu_id' => ['required', 'integer'],
            'qty'     => ['required', 'integer', 'min:0'],
        ]);

        Cart::setQty($data['menu_id'], $data['qty']);

        if ($request->wantsJson()) {
            return $this->summary();
        }

        return back();
    }

    public function remove(Request $request)
    {
        $data = $request->validate(['menu_id' => ['required', 'integer']]);
        Cart::remove($data['menu_id']);

        if ($request->wantsJson()) {
            return $this->summary();
        }

        return back()->with('toast', ['icon' => 'info', 'title' => 'Item dihapus dari keranjang']);
    }

    private function summary(array $extra = [])
    {
        return response()->json(array_merge([
            'count'           => Cart::count(),
            'subtotal'        => Cart::subtotal(),
            'total'           => Cart::total(),
            'subtotal_label'  => 'Rp ' . number_format(Cart::subtotal(), 0, ',', '.'),
            'total_label'     => 'Rp ' . number_format(Cart::total(), 0, ',', '.'),
        ], $extra));
    }
}
