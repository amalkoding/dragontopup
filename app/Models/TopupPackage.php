<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopupPackage extends Model
{
    protected $fillable = [
        'name',
        'image',
        'chip_amount',
        'price',
    ];

    public function histories()
    {
        return $this->hasMany(TopupHistory::class);
    }
}
