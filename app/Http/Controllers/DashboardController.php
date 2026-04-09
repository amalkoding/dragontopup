<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\TopupPackage;
use App\Models\TopupHistory;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalPackages = TopupPackage::count();
        $pendingTopups = TopupHistory::where('status', 'pending')->count();
        $successTopups = TopupHistory::where('status', 'success')->count();
        
        return view('dashboard', compact('totalUsers', 'totalPackages', 'pendingTopups', 'successTopups'));
    }
}
