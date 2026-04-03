<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        return view('frontend.index');
    }

    public function tracking(Request $request)
    {
        if ($request->isMethod('post')) {
            $trackingCode = strtoupper($request->input('tracking_code'));
            
            if (!str_starts_with($trackingCode, 'XPCARGOES_')) {
                return back()->with('error', 'Invalid tracking code format. Tracking codes must start with XPCARGOES_');
            }

            $package = Package::where('tracking_code', $trackingCode)->first();
            
            if (!$package) {
                return back()->with('error', 'Package not found with this tracking code');
            }

            $trackingLogs = $package->trackingLogs()->latest()->get();
            return view('frontend.tracking-result', compact('package', 'trackingLogs'));
        }

        return view('frontend.tracking');
    }

    public function trackByCode($code)
    {
        $trackingCode = strtoupper($code);
        
        if (!str_starts_with($trackingCode, 'XPCARGOES_')) {
            return redirect('/tracking')->with('error', 'Invalid tracking code format');
        }

        $package = Package::where('tracking_code', $trackingCode)->first();
        
        if (!$package) {
            return redirect('/tracking')->with('error', 'Package not found with this tracking code');
        }

        $trackingLogs = $package->trackingLogs()->latest()->get();
        return view('frontend.tracking-result', compact('package', 'trackingLogs'));
    }
}
