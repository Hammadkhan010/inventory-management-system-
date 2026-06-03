<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes, BelongsToUser;

    protected $fillable = [
        'user_id', 'category_id', 'supplier_id', 'name',
        'sku', 'price', 'quantity', 'minimum_stock', 'image'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function stockLogs()
    {
        return $this->hasMany(StockLog::class);
    }

    public function shops()
    {
        return $this->belongsToMany(Shop::class)
                    ->withPivot('previous_bill', 'new_bill', 'total_amount', 'supplied_at')
                    ->withTimestamps();
    }
}
