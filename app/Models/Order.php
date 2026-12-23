<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'code', 'tenant_id', 'table_number', 'status', 'payment_method',
        'is_paid', 'subtotal', 'service_fee', 'total',
    ];

    protected $casts = [
        'is_paid' => 'boolean',
    ];

    public const STATUS_LABELS = [
        'new'       => 'Baru',
        'preparing' => 'Sedang disiapkan',
        'ready'     => 'Siap diambil',
        'done'      => 'Selesai',
        'rejected'  => 'Ditolak',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? $this->status;
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public static function generateCode(Tenant $tenant): string
    {
        $initials = collect(explode(' ', $tenant->name))
            ->map(fn ($w) => strtoupper($w[0] ?? ''))
            ->take(2)->implode('');
        $initials = $initials ?: 'OD';
        $next = (Order::where('tenant_id', $tenant->id)->count() + 21);
        return $initials . '-' . str_pad($next, 3, '0', STR_PAD_LEFT);
    }
}
