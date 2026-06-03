<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use BelongsToUser;

    protected $fillable = ['user_id', 'shop_id', 'amount', 'type', 'payment_date', 'running_balance'];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
