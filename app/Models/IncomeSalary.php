<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomeSalary extends Model
{
    protected $fillable = [
        'client_id',
        'amount',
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
}