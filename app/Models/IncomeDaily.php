<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomeDaily extends Model
{
    protected $table = 'income_dailies';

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

    /*
    |--------------------------------------------------------------------------
    | Investment Relationship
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