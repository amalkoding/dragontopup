<?php

namespace App\Http\Controllers;

use App\Models\TopupPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TopupPackageController extends Controller
{
    public function index()
    {
        $packages = TopupPackage::latest()->get();
        return view('topup_packages.index', compact('packages'));
    }

    public function create()
    {
        return view('topup_packages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'chip_amount' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('packages', 'public');
        }

        TopupPackage::create($data);

        return redirect()->route('topup-packages.index')
            ->with('success', 'Topup package created successfully.');
    }

    public function edit(TopupPackage $topupPackage)
    {
        return view('topup_packages.edit', ['package' => $topupPackage]);
    }

    public function update(Request $request, TopupPackage $topupPackage)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'chip_amount' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            // Delete old image
            if ($topupPackage->image) {
                Storage::disk('public')->delete($topupPackage->image);
            }
            $data['image'] = $request->file('image')->store('packages', 'public');
        }

        $topupPackage->update($data);

        return redirect()->route('topup-packages.index')
            ->with('success', 'Topup package updated successfully.');
    }

    public function destroy(TopupPackage $topupPackage)
    {
        if ($topupPackage->image) {
            Storage::disk('public')->delete($topupPackage->image);
        }
        $topupPackage->delete();

        return redirect()->route('topup-packages.index')
            ->with('success', 'Topup package deleted successfully.');
    }
}
