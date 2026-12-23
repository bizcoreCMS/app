<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipAddOn extends Model
{
    protected $fillable = [
        'code',
        'category',
        'name',
        'quantity',
        'unit',
        'monthly_price_cents',
        'yearly_price_cents',
        'minimum_plan_code',
        'is_approved',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
        ];
    }
}
