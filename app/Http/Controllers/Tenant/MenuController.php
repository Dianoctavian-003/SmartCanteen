<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $tenant = Auth::user()->tenant;
        $search = trim($request->query('q', ''));

        $menus = $tenant->menus()
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        return view('tenant.menu', compact('tenant', 'menus', 'search'));
    }

    public function create()
    {
        return view('tenant.menu-create', ['tenant' => Auth::user()->tenant]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'         => ['required', 'string', 'max:100'],
            'category'     => ['nullable', 'string', 'max:50'],
            'price'        => ['required', 'integer', 'min:0'],
            'description'  => ['nullable', 'string', 'max:255'],
            'photo'        => ['nullable', 'image', 'max:4096'],
            'is_available' => ['nullable'],
        ], [
            'name.required'  => 'Nama menu wajib diisi.',
            'price.required' => 'Harga menu wajib diisi.',
            'photo.image'    => 'Foto harus berupa gambar.',
        ]);

        $path = null;
        if ($request->hasFile('photo')) {
            $path = $request->file('photo')->store('menu', 'public');
        }

        $menu = Auth::user()->tenant->menus()->create([
            'name'         => $data['name'],
            'category'     => $data['category'] ?? null,
            'price'        => $data['price'],
            'description'  => $data['description'] ?? null,
            'photo'        => $path,
            'is_available' => $request->boolean('is_available', true),
        ]);

        return redirect()->route('tenant.menu.success', ['menu' => $menu->id]);
    }

    public function success(Request $request)
    {
        $menu = Auth::user()->tenant->menus()->findOrFail($request->query('menu'));

        return view('tenant.menu-success', compact('menu'));
    }

    public function toggle(Menu $menu)
    {
        abort_unless($menu->tenant_id === Auth::user()->tenant_id, 403);
        $menu->update(['is_available' => ! $menu->is_available]);

        return back()->with('toast', [
            'icon'  => $menu->is_available ? 'success' : 'info',
            'title' => $menu->name . ($menu->is_available ? ' diaktifkan' : ' dinonaktifkan'),
        ]);
    }
}
