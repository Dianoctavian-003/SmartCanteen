<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->query('q', ''));
        $category = $request->query('cat', 'Semua');

        $tenants = Tenant::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('tags', 'like', "%{$search}%")
                    ->orWhereHas('menus', fn ($m) => $m->where('name', 'like', "%{$search}%"));
            })
            ->when($category !== 'Semua', function ($query) use ($category) {
                $query->whereHas('menus', fn ($m) => $m->where('category', $category));
            })
            ->orderByDesc('is_open')
            ->orderByDesc('rating')
            ->get();

        $categories = ['Semua', 'Makanan', 'Minuman'];

        return view('buyer.home', compact('tenants', 'categories', 'search', 'category'));
    }
}
