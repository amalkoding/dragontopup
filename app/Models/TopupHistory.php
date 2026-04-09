<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TopupHistory extends Model
{
    protected $table = 'topup_histories';

    protected $fillable = [
        'merchant_order_id',
        'topup_package_id',
        'player_id',
        'wa_number',
        'status',
        'reference',
        'payment_method',
        'payment_url',
    ];

    public function package()
    {
        return $this->belongsTo(TopupPackage::class, 'topup_package_id');
    }
}
