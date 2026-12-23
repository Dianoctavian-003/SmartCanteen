<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'tenant_id', 'name', 'category', 'price', 'description', 'photo', 'is_available',
    ];

    protected $casts = [
        'is_available' => 'boolean',
        'price'        => 'integer',
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function photoUrl(): string
    {
        if (! $this->photo) {
            return asset('images/menu/cat-default.svg');
        }
        if (str_starts_with($this->photo, 'images/')) {
            return asset($this->photo);
        }
        return asset('storage/' . $this->photo);
    }
}
