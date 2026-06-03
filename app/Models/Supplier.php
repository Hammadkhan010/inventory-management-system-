<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes, BelongsToUser;

    protected $fillable = ['user_id', 'name', 'contact_info', 'balance', 'address'];

    public function ledgers()
    {
        return $this->hasMany(Ledger::class, 'reference_id')->where('type', 'supplier');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
