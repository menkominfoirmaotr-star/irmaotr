<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    public function paymentmethod(): HasMany
    {
        return $this->hasMany(paymentmethod::class);
    }

    public function orderProduct(): HasMany
    {
        return $this->hasMany(orderproduct::class);
    }
}   
