<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory, BelongsToUser;

    protected $fillable = ['user_id', 'name', 'mobile', 'balance', 'address'];

    public function ledgers()
    {
        return $this->hasMany(Ledger::class, 'reference_id')->where('type', 'shop');
    }

    public function products()
    {
        return $this->belongsToMany(Product::class)
                    ->withPivot('previous_bill', 'new_bill', 'total_amount', 'supplied_at')
                    ->withTimestamps();
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }
}
