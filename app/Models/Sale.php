<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'tanggal',
        'total',
    ];

    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }
}