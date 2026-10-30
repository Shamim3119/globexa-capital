<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomeGeneration extends Model
{
    protected $table = 'income_generations';

    protected $fillable = [
        'client_id',
        'amount',
        'invest_id',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Client Receiving Generation Income
    |--------------------------------------------------------------------------
    */

    public function client()
    {
        return $this->belongsTo(
            Client::class,
            'client_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Investment Generating Income
    |--------------------------------------------------------------------------
    */

    public function investment()
    {
        return $this->belongsTo(
            Investment::class,
            'invest_id'
        );
    }
}