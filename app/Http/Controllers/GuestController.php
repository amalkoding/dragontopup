<?php

namespace App\Http\Controllers;

use App\Models\TopupHistory;
use App\Models\TopupPackage;
use Illuminate\Http\Request;
use Royryando\Duitku\Facades\Duitku;
use Illuminate\Support\Facades\Log;

class GuestController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function topup()
    {
        $packages = TopupPackage::all();
        
        // Fetch available payment methods (checking for any package price to get broad list)
        $minPrice = $packages->min('price') ?? 10000;
        try {
            $paymentMethods = Duitku::paymentMethods($minPrice);
        } catch (\Exception $e) {
            $paymentMethods = [];
            Log::error("Duitku Error: " . $e->getMessage());
        }

        return view('topup', compact('packages', 'paymentMethods'));
    }

    public function storeTopup(Request $request)
    {
        $request->validate([
            'topup_package_id' => 'required|exists:topup_packages,id',
            'player_id' => 'required|string|max:255',
            'wa_number' => 'required|string|max:20',
            'payment_method' => 'required|string',
        ]);

        $package = TopupPackage::findOrFail($request->topup_package_id);
        $merchantOrderId = 'TRX-' . time() . '-' . rand(1000, 9999);

        // Create initial history record
        $history = TopupHistory::create([
            'merchant_order_id' => $merchantOrderId,
            'topup_package_id' => $package->id,
            'player_id' => $request->player_id,
            'wa_number' => $request->wa_number,
            'payment_method' => $request->payment_method,
            'status' => 'pending',
        ]);

        try {
            // Create Duitku Invoice
            $response = Duitku::createInvoice(
                $merchantOrderId, 
                $package->price, 
                $request->payment_method, 
                $package->name, 
                $request->player_id, 
                $request->wa_number . '@duitku.com', // Dummy email for required field
                120 // 2 hours expiry
            );

            if ($response['success']) {
                $history->update([
                    'reference' => $response['reference'] ?? null,
                    'payment_url' => $response['payment_url'] ?? null,
                ]);

                return redirect($response['payment_url']);
            } else {
                Log::error("Duitku Invoice Error: " . ($response['message'] ?? 'Unknown error'));
                return redirect()->back()->with('error', 'Gagal membuat pesanan pembayaran: ' . ($response['message'] ?? ''));
            }
        } catch (\Exception $e) {
            Log::error("Duitku Exception: " . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghubungi layanan pembayaran.');
        }
    }

    public function status(Request $request)
    {
        $histories = null;
        if ($request->has('player_id')) {
            $histories = TopupHistory::with('package')
                ->where('player_id', $request->player_id)
                ->latest()
                ->get();
        }

        return view('status', compact('histories'));
    }
}
