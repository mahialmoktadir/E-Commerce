<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BkashPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'bkash_number',
        'trx_id',
        'amount',
    ];
}
