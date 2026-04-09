<?php

namespace App\Http\Controllers;

use App\Models\TopupHistory;
use App\Models\TopupPackage;
use Illuminate\Http\Request;

class TopupHistoryController extends Controller
{
    public function index()
    {
        $topups = TopupHistory::with('package')->latest()->get();
        return view('topup_histories.index', compact('topups'));
    }

    public function create()
    {
        $packages = TopupPackage::all();
        return view('topup_histories.create', compact('packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'topup_package_id' => 'required|exists:topup_packages,id',
            'player_id' => 'required|string',
            'wa_number' => 'required|string',
            'status' => 'required|in:pending,success,failed',
        ]);

        TopupHistory::create($request->all());

        return redirect()->route('topup-histories.index')
            ->with('success', 'Topup history record created successfully.');
    }

    public function edit(TopupHistory $topupHistory)
    {
        $packages = TopupPackage::all();
        return view('topup_histories.edit', ['topup' => $topupHistory, 'packages' => $packages]);
    }

    public function update(Request $request, TopupHistory $topupHistory)
    {
        $request->validate([
            'topup_package_id' => 'required|exists:topup_packages,id',
            'player_id' => 'required|string',
            'wa_number' => 'required|string',
            'status' => 'required|in:pending,success,failed',
        ]);

        $topupHistory->update($request->all());

        return redirect()->route('topup-histories.index')
            ->with('success', 'Topup history record updated successfully.');
    }

    public function destroy(TopupHistory $topupHistory)
    {
        $topupHistory->delete();

        return redirect()->route('topup-histories.index')
            ->with('success', 'Topup history record deleted successfully.');
    }
}
