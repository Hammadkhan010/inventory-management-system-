<?php

namespace App\Models;

use App\Traits\BelongsToUser;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ledger extends Model
{
    use HasFactory, BelongsToUser;

    protected $fillable = [
        'user_id',
        'type',
        'reference_id',
        'transaction_type',
        'amount',
        'date',
        'note',
        'running_balance'
    ];

    protected $casts = [
        'date'            => 'date',
        'amount'          => 'decimal:2',
        'running_balance' => 'decimal:2',
    ];

    public function reference()
    {
        if ($this->type === 'shop') {
            return $this->belongsTo(Shop::class, 'reference_id');
        }
        return $this->belongsTo(Supplier::class, 'reference_id');
    }

    public function getReferenceNameAttribute()
    {
        if ($this->type === 'shop') {
            return $this->belongsTo(Shop::class, 'reference_id')->first()->name ?? 'N/A';
        }
        return $this->belongsTo(Supplier::class, 'reference_id')->first()->name ?? 'N/A';
    }
}
