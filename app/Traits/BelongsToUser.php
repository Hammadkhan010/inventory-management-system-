<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

trait BelongsToUser
{
    /**
     * Boot the trait — apply global scope and auto-set user_id on create.
     */
    protected static function bootBelongsToUser(): void
    {
        // Global scope: every query filters by the logged-in user
        static::addGlobalScope('user', function (Builder $builder) {
            if (Auth::check()) {
                $builder->where((new static)->getTable() . '.user_id', Auth::id());
            }
        });

        // Auto-fill user_id when creating a new record
        static::creating(function ($model) {
            if (Auth::check() && empty($model->user_id)) {
                $model->user_id = Auth::id();
            }
        });
    }

    /**
     * Relationship back to the owning user.
     */
    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
