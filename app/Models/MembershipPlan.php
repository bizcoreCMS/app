<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MembershipPlan extends Model
{
    protected $fillable = [
        'code',
        'name',
        'monthly_price_cents',
        'yearly_price_cents',
        'assistant_allowance_mb',
        'storage_gb',
        'team_seats',
        'white_label',
        'support_level',
        'paid_app_downloads',
        'sort_order',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'white_label' => 'boolean',
            'paid_app_downloads' => 'boolean',
            'is_available' => 'boolean',
        ];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
