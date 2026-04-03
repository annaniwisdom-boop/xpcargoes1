<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\TrackingLog;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::latest()->paginate(10);
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        return view('admin.packages.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'length' => 'required|numeric|min:0',
            'width' => 'required|numeric|min:0',
            'height' => 'required|numeric|min:0',
            'type_of_goods' => 'required|string|max:255',
            'origin_location' => 'required|string|max:255',
            'current_location' => 'nullable|string|max:255',
            'delivery_mode' => 'required|string|max:255',
            'fees_paid' => 'required|numeric|min:0',
            'status' => 'required|in:Registered,Approved by Courier,In Transit,Held,Ready for Pickup,Delivered',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.packages.create')
                ->withErrors($validator)
                ->withInput();
        }

        $package = Package::create([
            'tracking_code' => Package::generateTrackingCode(),
            'length' => $request->length,
            'width' => $request->width,
            'height' => $request->height,
            'type_of_goods' => $request->type_of_goods,
            'origin_location' => $request->origin_location,
            'current_location' => $request->current_location,
            'delivery_mode' => $request->delivery_mode,
            'fees_paid' => $request->fees_paid,
            'status' => $request->status,
        ]);

        TrackingLog::create([
            'package_id' => $package->id,
            'status' => $request->status,
            'location' => $request->origin_location,
        ]);

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package created successfully with tracking code: ' . $package->tracking_code);
    }

    public function show(Package $package)
    {
        $trackingLogs = $package->trackingLogs()->latest()->get();
        return view('admin.packages.show', compact('package', 'trackingLogs'));
    }

    public function edit(Package $package)
    {
        return view('admin.packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package)
    {
        $validator = Validator::make($request->all(), [
            'length' => 'required|numeric|min:0',
            'width' => 'required|numeric|min:0',
            'height' => 'required|numeric|min:0',
            'type_of_goods' => 'required|string|max:255',
            'origin_location' => 'required|string|max:255',
            'current_location' => 'nullable|string|max:255',
            'delivery_mode' => 'required|string|max:255',
            'fees_paid' => 'required|numeric|min:0',
            'status' => 'required|in:Registered,Approved by Courier,In Transit,Held,Ready for Pickup,Delivered',
        ]);

        if ($validator->fails()) {
            return redirect()->route('admin.packages.edit', $package->id)
                ->withErrors($validator)
                ->withInput();
        }

        $oldStatus = $package->status;
        
        $package->update([
            'length' => $request->length,
            'width' => $request->width,
            'height' => $request->height,
            'type_of_goods' => $request->type_of_goods,
            'origin_location' => $request->origin_location,
            'current_location' => $request->current_location,
            'delivery_mode' => $request->delivery_mode,
            'fees_paid' => $request->fees_paid,
            'status' => $request->status,
        ]);

        if ($oldStatus !== $request->status) {
            TrackingLog::create([
                'package_id' => $package->id,
                'status' => $request->status,
                'location' => $request->current_location ?? $request->origin_location,
            ]);
        }

        return redirect()->route('admin.packages.index')
            ->with('success', 'Package updated successfully');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('admin.packages.index')
            ->with('success', 'Package deleted successfully');
    }

    public function generateReceipt(Package $package)
    {
        $pdf = Pdf::loadView('admin.packages.receipt', compact('package'));
        return $pdf->download('receipt-' . $package->tracking_code . '.pdf');
    }
}
