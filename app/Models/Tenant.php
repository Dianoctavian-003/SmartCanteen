<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    protected $fillable = [
        'name', 'slug', 'tags', 'logo', 'banner', 'rating', 'prep_time', 'is_open',
    ];

    protected $casts = [
        'is_open' => 'boolean',
        'rating'  => 'float',
    ];

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
