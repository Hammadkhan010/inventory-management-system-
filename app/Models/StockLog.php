<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLog extends Model
{
    use HasFactory, BelongsToUser;

    protected $fillable = ['user_id', 'product_id', 'type', 'quantity', 'notes'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
