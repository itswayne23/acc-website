<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'price',
        'billing_cycle',
        'speed_mbps',
        'speed_label',
        'validity',
        'is_popular',
        'badge_text',
        'cta_url',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'price' => 'integer',
        'speed_mbps' => 'integer',
        'is_popular' => 'boolean',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function inquiries(): HasMany
    {
        return $this->hasMany(Inquiry::class);
    }
}
