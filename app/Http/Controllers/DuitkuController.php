<?php

namespace App\Http\Controllers;

use App\Models\TopupHistory;
use Royryando\Duitku\Http\Controllers\DuitkuBaseController;
use Illuminate\Support\Facades\Log;

class DuitkuController extends DuitkuBaseController
{
    /**
     * Triggered if receiving a successful transaction callback from Duitku
     */
    protected function onPaymentSuccess(
        string $orderId, 
        string $productDetail, 
        int $amount, 
        string $paymentCode,
        string $shopeeUserHash, 
        string $reference, 
        string $additionalParam
    ): void
    {
        Log::info("Duitku Payment Success: Order ID $orderId");
        
        $history = TopupHistory::where('merchant_order_id', $orderId)->first();
        
        if ($history) {
            $history->update([
                'status' => 'success',
                'reference' => $reference
            ]);
        }
    }

    /**
     * Triggered if receiving a failed status from callback
     */
    protected function onPaymentFailed(
        string $orderId, 
        string $productDetail, 
        int $amount, 
        string $paymentCode,
        string $shopeeUserHash, 
        string $reference, 
        string $additionalParam
    ): void
    {
        Log::warning("Duitku Payment Failed: Order ID $orderId");
        
        $history = TopupHistory::where('merchant_order_id', $orderId)->first();
        
        if ($history) {
            $history->update([
                'status' => 'failed',
                'reference' => $reference
            ]);
        }
    }
}
