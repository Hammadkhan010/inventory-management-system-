<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes, BelongsToUser;

    protected $fillable = ['user_id', 'name', 'description'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
