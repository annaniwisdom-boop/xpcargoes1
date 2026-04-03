<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPackages = Package::count();
        $inTransit = Package::where('status', 'In Transit')->count();
        $delivered = Package::where('status', 'Delivered')->count();
        $pending = Package::where('status', 'Registered')->count();
        
        return view('admin.dashboard', compact(
            'totalPackages',
            'inTransit',
            'delivered',
            'pending'
        ));
    }
}
