<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $table = 'payments';
protected $fillable = [
        'from_city', 'to_city', 'travel_date',
        'seats', 'passengers', 'amount', 'status',
    ];

    protected $casts = [
        'seats' => 'array',
        'passengers' => 'array',
        'amount' => 'decimal:2',
    ];

}
