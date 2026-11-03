<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientBanner extends Model
{
    protected $table = 'client_banners';

    protected $fillable = [
        'image',
        'title',
        'description',
        'link_type',
        'link',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}