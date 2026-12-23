<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['slug', 'name', 'description'])]
class AdminPermission extends Model
{
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(AdminRole::class, 'admin_permission_role')
            ->withTimestamps();
    }
}
