<?php

namespace App\Support;

use App\Models\Menu;
use App\Models\Tenant;
use Illuminate\Support\Facades\Session;

class Cart
{
    public const SERVICE_FEE = 2000;

    protected static function data(): array
    {
        return Session::get('cart', ['tenant_id' => null, 'items' => []]);
    }

    protected static function save(array $data): void
    {
        Session::put('cart', $data);
    }

    public static function tenant(): ?Tenant
    {
        $id = static::data()['tenant_id'] ?? null;
        return $id ? Tenant::find($id) : null;
    }

    public static function items(): array
    {
        return static::data()['items'] ?? [];
    }

    public static function count(): int
    {
        return collect(static::items())->sum('qty');
    }

    public static function add(Menu $menu, int $qty = 1, ?string $note = null): void
    {
        $data = static::data();

        if ($data['tenant_id'] && $data['tenant_id'] !== $menu->tenant_id) {
            $data = ['tenant_id' => null, 'items' => []];
        }
        $data['tenant_id'] = $menu->tenant_id;

        $key = (string) $menu->id;
        if (isset($data['items'][$key])) {
            $data['items'][$key]['qty'] += $qty;
            if ($note !== null) {
                $data['items'][$key]['note'] = $note;
            }
        } else {
            $data['items'][$key] = [
                'menu_id' => $menu->id,
                'name'    => $menu->name,
                'price'   => $menu->price,
                'photo'   => $menu->photoUrl(),
                'qty'     => $qty,
                'note'    => $note,
            ];
        }
        static::save($data);
    }

    public static function setQty(int $menuId, int $qty): void
    {
        $data = static::data();
        $key = (string) $menuId;
        if (! isset($data['items'][$key])) {
            return;
        }
        if ($qty <= 0) {
            unset($data['items'][$key]);
        } else {
            $data['items'][$key]['qty'] = $qty;
        }
        if (empty($data['items'])) {
            $data['tenant_id'] = null;
        }
        static::save($data);
    }

    public static function remove(int $menuId): void
    {
        static::setQty($menuId, 0);
    }

    public static function subtotal(): int
    {
        return collect(static::items())->sum(fn ($i) => $i['price'] * $i['qty']);
    }

    public static function serviceFee(): int
    {
        return static::count() > 0 ? self::SERVICE_FEE : 0;
    }

    public static function total(): int
    {
        return static::subtotal() + static::serviceFee();
    }

    public static function clear(): void
    {
        Session::forget('cart');
    }
}
