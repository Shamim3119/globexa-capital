<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomeIB extends Model
{
    protected $table = 'income_ib';

    protected $fillable = [
        'client_id',
        'amount',
        'balance',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'balance' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Client Relationship
    |--------------------------------------------------------------------------
    */

    public function client()
    {
        return $this->belongsTo(
            Client::class,
            'client_id'
        );
    }
}